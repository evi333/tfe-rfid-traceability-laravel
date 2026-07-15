<?php
namespace App\Jobs;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Artisan;
use App\Models\readings;
use Socket;
use Exception;
use DOMDocument;
use PDO;
use PDOException;


function status_check($tag)
{
    $server = "10.216.100.32";
    $database = "tagpilot";
    $username = "ROUser01";
    $password = "b5vZvPB5eY+?GmDn";
    // Connection string
    $dsn = "sqlsrv:Server=$server;Database=$database";
    try {
        $conn = new PDO($dsn, $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        // SQL query (adjust the query to your needs)
        $consulta_sql = "SELECT status
        FROM ContainerObjHistory 
        WHERE logicalId  ='$tag'
        AND changeDate = (
        SELECT MAX(changeDate)
        FROM ContainerObjHistory
        WHERE logicalId  ='$tag');";
        // Prepare and execute the query
        $stmt = $conn->prepare($consulta_sql);
        $stmt->execute();
        // Fetch and display each row
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            implode(" ", $row);
            return $row['status'];
        }   
    } catch (PDOException $e) {
        echo "Ocurrió un error al conectar a la base de datos: " . $e->getMessage();
    } finally {
        // Ensure the connection and statement are closed properly
        unset($stmt);
        unset($conn);
    }
}

function name_check($tag)
{
    $server = "10.216.100.32";
    $database = "tagpilot";
    $username = "ROUser01";
    $password = "b5vZvPB5eY+?GmDn";
    // Connection string
    $dsn = "sqlsrv:Server=$server;Database=$database";
    try {
        $conn = new PDO($dsn, $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        // SQL query (adjust the query to your needs)
        $consulta_sql = "SELECT charge
        FROM ContainerObjHistory
        WHERE logicalId  ='$tag'
        AND changeDate = (
        SELECT MAX(changeDate)
        FROM ContainerObjHistory
        WHERE logicalId  ='$tag');";
        // Prepare and execute the query
        $stmt = $conn->prepare($consulta_sql);
        $stmt->execute();
        // Fetch and display each row
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            implode(" ", $row);
            return $row['charge'];
        }
    } catch (PDOException $e) {
        echo "1:Ocurrió un error al conectar a la base de datos: " . $e->getMessage();
    } finally {
        // Ensure the connection and statement are closed properly
        unset($stmt);
        unset($conn);
    }
}

function number_check($tag)
{
    $server = "10.216.100.32";
    $database = "tagpilot";
    $username = "ROUser01";
    $password = "b5vZvPB5eY+?GmDn";
    // Connection string
    $dsn = "sqlsrv:Server=$server;Database=$database";
    try {
        $conn = new PDO($dsn, $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        // SQL query (adjust the query to your needs)
        $consulta_sql = "SELECT material
        FROM ContainerObjHistory
        WHERE logicalId  ='$tag'
        AND changeDate = (
        SELECT MAX(changeDate)
        FROM ContainerObjHistory
        WHERE logicalId  ='$tag');";
        // Prepare and execute the query
        $stmt = $conn->prepare($consulta_sql);
        $stmt->execute();
        // Fetch and display each row
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            implode(" ", $row);
            return $row['material'];
        }
    } catch (PDOException $e) {
        echo "Ocurrió un error al conectar a la base de datos: " . $e->getMessage();
    } finally {
        // Ensure the connection and statement are closed properly
        unset($stmt);
        unset($conn);
    }
}

class FetchAntennaData implements ShouldQueue
{
    private $server;
    private $database;
    private $username;
    private $password;

    public function __construct()
    {
        $this->server = env('DB_HOST_SECONDARY', 'localhost');
        $this->database = env('DB_DATABASE_SECONDARY', 'database');
        $this->username = env('DB_USERNAME_SECONDARY', 'root');
        $this->password = env('DB_PASSWORD_SECONDARY', '');
    }

    private function connect()
    {
        $dsn = "sqlsrv:Server={$this->server};Database={$this->database}";
        try {
            $conn = new PDO($dsn, $this->username, $this->password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $conn;
        } catch (PDOException $e) {
            throw new Exception("Database connection error: " . $e->getMessage());
        }
    }

    public function status_check($tag)
    {
        // Connection string
        try {
            $conn = $this->connect();
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // SQL query (adjust the query to your needs)
            $sql = "SELECT status
            FROM ContainerObjHistory 
            WHERE logicalId  ='$tag'
            AND changeDate = (
            SELECT MAX(changeDate)
            FROM ContainerObjHistory
            WHERE logicalId  ='$tag');";
            // Prepare and execute the query
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            // Fetch and display each row
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                implode(" ", $row);
                return $row['status'];
            }   
        } catch (PDOException $e) {
            echo "Ocurrió un error al conectar a la base de datos: " . $e->getMessage();
        } finally {
            // Ensure the connection and statement are closed properly
            unset($stmt);
            unset($conn);
        }
    }


    public function nameCheck($tag)
    {
        $conn = $this->connect();
        $sql = "SELECT charge FROM ContainerObjHistory WHERE logicalId = :tag AND changeDate = (SELECT MAX(changeDate) FROM ContainerObjHistory WHERE logicalId = :tag)";
        $stmt = $conn->prepare($sql);
        $stmt->execute(['tag' => $tag]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $row['charge'] : null;
    }

    public function numberCheck($tag)
    {
        $conn = $this->connect();
        $sql = "SELECT material FROM ContainerObjHistory WHERE logicalId = :tag AND changeDate = (SELECT MAX(changeDate) FROM ContainerObjHistory WHERE logicalId = :tag)";
        $stmt = $conn->prepare($sql);
        $stmt->execute(['tag' => $tag]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $row['material'] : null;
    }
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public function handle()
    {
        try {
            Artisan::call('queue:work', ['--stop-when-empty' => true]);
            $output = Artisan::output();
            \Log::info("Started queue worker: " . $output);
        } catch (Exception $e) {
            \Log::error("Error starting queue worker: " . $e->getMessage());
        }
        Log::info('Job started: FetchAntennaData');
        $host = "10.216.112.74";
        $port = 10001;
        $socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
        if (!$socket) {
            echo "socket_create() failed: reason: " . socket_strerror(socket_last_error()) . "\n";
            return;
        }
        echo "Attempting to connect to '{$host}' on port '{$port}'...\n";
        if (!socket_connect($socket, $host, $port)) {
            echo "socket_connect() failed.\nReason: " . socket_strerror(socket_last_error($socket)) . "\n";
            return;
        }
        // Hardcoded XML data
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
        echo "Connected to '{$host}' on port '{$port}'...\n";
        while ($out = socket_read($socket, 2048)) {
            Log::info("Received data: " . $out);
            try {
                $doc = new DOMDocument();
                $doc->loadXML($out);
                $prettyXml = $doc->saveXML();
                // echo $prettyXml . "\n";
                
                $tags = $doc->getElementsByTagName('tagID');
                foreach ($tags as $tag) {
                    $elementValue = $tag->nodeValue ? $tag->nodeValue : "Empty Element";
                    $byteString = hex2bin($elementValue);
                    $asciiString = $byteString; // Assuming it's already ASCII
                    $existingReading = Readings::where('tag', $asciiString)->first(); //We check if the value is already in the database
                    if (!$existingReading) {
                        $name = name_check($asciiString);//Name of the tag
                        $results = status_check($asciiString);//Status of the tag
                        $number = number_check($asciiString); //Number of the tag
                            if ($results == "AS" || $results == "ausschuss") {
                                readings::create([
                                    'tag' => $asciiString,
                                    'status' => "AS",
                                    'geometry' => $name, 
                                    'material_number' => $number,
                                    'booked' => "Booked"
                                ]); //We insert the value into the database
                                echo "Part booked correctly!";
                            } else {
                                readings::create([
                                    'tag' => $asciiString,
                                    'status' => $results,
                                    'geometry' => $name,
                                    'material_number' => $number,
                                    'booked' => "Not Booked"
                                ]); //We insert the value into the database
                                echo "Part not booked!";
                            }
                        echo "Status: " . $results . "\n";
                        echo "Material number: " . $number . "\n";
                        echo "RFID Value inserted: " . $asciiString . "\n";
                    } else {
                        echo "  RFID Value already in the system: " . $asciiString . "\n";
                    }
                }
                // Further processing can be implemented here
            } catch (Exception $e) {
                echo "Error: " . $e->getMessage() . "\n";
            }
        }
        socket_close($socket);
    }
}