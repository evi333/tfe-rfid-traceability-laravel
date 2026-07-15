<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DebugController extends Controller
{
    public function index()
    {
        return view('debug');
    }

    public function testDb(Request $request)
    {
        $tag = $request->input('tag');

        try {
            // IMPORTANT: assumes you created a "prod" connection in config/database.php
            $row = DB::connection('prod')
                ->table('ContainerObjHistory')
                ->select('status', 'charge', 'material', 'changeDate')
                ->where('logicalId', $tag)
                ->orderByDesc('changeDate')
                ->first();

            return back()->with('result', [
                'ok' => true,
                'type' => 'db',
                'tag' => $tag,
                'data' => $row,
            ]);
        } catch (\Throwable $e) {
            return back()->with('result', [
                'ok' => false,
                'type' => 'db',
                'tag' => $tag,
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function testAntenna()
    {
        $host = "10.216.112.74";
        $port = 10001;

        try {
            $socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
            if (!$socket) {
                throw new \Exception("socket_create failed: " . socket_strerror(socket_last_error()));
            }

            // 2 seconds timeout so it doesn't hang
            socket_set_option($socket, SOL_SOCKET, SO_RCVTIMEO, ['sec' => 2, 'usec' => 0]);
            socket_set_option($socket, SOL_SOCKET, SO_SNDTIMEO, ['sec' => 2, 'usec' => 0]);

            if (!socket_connect($socket, $host, $port)) {
                throw new \Exception("socket_connect failed: " . socket_strerror(socket_last_error($socket)));
            }

            $xml = <<<XML
<frame>
  <cmd>
    <id>1</id>
    <hostGreetings>
      <readerType>SIMATIC_RF610R</readerType>
      <supportedVersions>
        <version>V3.1</version>
      </supportedVersions>
    </hostGreetings>
  </cmd>
</frame>
XML;

            socket_write($socket, $xml, strlen($xml));

            $reply = socket_read($socket, 4096);
            socket_close($socket);

            return back()->with('result', [
                'ok' => true,
                'type' => 'antenna',
                'host' => $host,
                'port' => $port,
                'data' => $reply,
            ]);
        } catch (\Throwable $e) {
            return back()->with('result', [
                'ok' => false,
                'type' => 'antenna',
                'host' => $host,
                'port' => $port,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
