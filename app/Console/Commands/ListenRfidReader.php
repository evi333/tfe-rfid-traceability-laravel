<?php

namespace App\Console\Commands;

use App\Services\Readings\ReadingService;
use App\Services\Rfid\RfidXmlParser;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Throwable;

class ListenRfidReader extends Command
{
    protected $signature = 'rfid:listen {--once : Stop after the first successful socket read}';

    protected $description = 'Listen to the RFID reader through TCP/IP and store detected readings';

    public function __construct(
        private readonly RfidXmlParser $xmlParser,
        private readonly ReadingService $readingService
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $host = config('rfid.host');
        $port = config('rfid.port');
        $reconnectSeconds = config('rfid.reconnect_seconds', 5);

        $this->info("Starting RFID listener on {$host}:{$port}");

        while (true) {
            $socket = null;

            try {
                $socket = $this->connect($host, $port);

                $this->sendHostGreetings($socket);

                $this->listen($socket);

            } catch (Throwable $exception) {
                $this->error($exception->getMessage());

                Log::error('RFID listener error', [
                    'message' => $exception->getMessage(),
                ]);

                if ($socket !== null) {
                    @socket_close($socket);
                }

                if ($this->option('once')) {
                    return self::FAILURE;
                }

                $this->warn("Reconnecting in {$reconnectSeconds} seconds...");
                sleep($reconnectSeconds);
            }
        }
    }

    private function connect(string $host, int $port): mixed
    {
        $socket = @socket_create(AF_INET, SOCK_STREAM, SOL_TCP);

        if ($socket === false) {
            throw new \RuntimeException('Could not create TCP socket: ' . socket_strerror(socket_last_error()));
        }

        $this->info("Connecting to RFID reader {$host}:{$port}...");

        $connected = @socket_connect($socket, $host, $port);

        if ($connected === false) {
            $error = socket_last_error($socket);
            @socket_close($socket);

            throw new \RuntimeException('Could not connect to RFID reader: ' . socket_strerror($error));
        }

        $this->info('Connected to RFID reader.');

        return $socket;
    }

    private function sendHostGreetings(mixed $socket): void
    {
        $readerType = config('rfid.reader_type', 'SIMATIC_RF610R');
        $version = config('rfid.xml_version', 'V3.1');

        $xml = <<<XML
<frame>
    <cmd>
        <id>1</id>
        <hostGreetings>
            <readerType>{$readerType}</readerType>
            <supportedVersions>
                <version>{$version}</version>
            </supportedVersions>
        </hostGreetings>
    </cmd>
</frame>
XML;

        $written = @socket_write($socket, $xml, strlen($xml));

        if ($written === false) {
            throw new \RuntimeException('Could not send hostGreetings to RFID reader.');
        }

        $this->info('hostGreetings sent.');
    }

    private function listen(mixed $socket): void
    {
        $buffer = '';

        while (true) {
            $readSockets = [$socket];
            $writeSockets = null;
            $exceptSockets = null;

            $changedSockets = @socket_select(
                $readSockets,
                $writeSockets,
                $exceptSockets,
                1
            );

            if ($changedSockets === false) {
                throw new \RuntimeException('Error waiting for data from RFID reader.');
            }

            if ($changedSockets === 0) {
                // No data received in this second. Continue listening.
                continue;
            }

            $chunk = @socket_read($socket, 4096);

            if ($chunk === false) {
                throw new \RuntimeException('Error reading data from RFID reader.');
            }

            if ($chunk === '') {
                throw new \RuntimeException('RFID reader closed the TCP connection.');
            }

            $buffer .= $chunk;

            $tags = $this->xmlParser->extractTagsFromBuffer($buffer);

            foreach ($tags as $tag) {
                $reading = $this->readingService->processTag($tag);

                if ($reading === null) {
                    continue;
                }

                $this->info("RFID processed: {$reading->tag} - {$reading->booked}");
            }

            if ($this->option('once')) {
                return;
            }
        }
    }
}