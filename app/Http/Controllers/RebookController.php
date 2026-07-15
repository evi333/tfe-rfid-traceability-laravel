<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;
use App\Models\readings;
use PDO;
use PDOException;
use Illuminate\Http\Request;

class RebookController extends Controller
{
    public function fetchSqlServerStatus($tag)
    {
        $server = "10.216.100.32";
        $database = "tagpilot";
        $username = "ROUser01";
        $password = "b5vZvPB5eY+?GmDn";
        $dsn = "sqlsrv:Server=$server;Database=$database";

        try {
            $conn = new PDO($dsn, $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $query = "SELECT status
            FROM ContainerObjHistory 
            WHERE logicalId  ='$tag'
            AND changeDate = (
            SELECT MAX(changeDate)
            FROM ContainerObjHistory
            WHERE logicalId  ='$tag');";
            // Prepare and execute the query
            $stmt = $conn->prepare($query);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            // Fetch and display each row
            return $result['status'] ?? null;
        } catch (PDOException $e) {
            Log::error("Ocurrió un error al conectar a la base de datos: " . $e->getMessage());
            return null;
        } finally {
            unset($stmt);
            unset($conn);
        }
    }

    public function checkAndUpdateTagStatus()
    {
        $tags = Readings::orderBy('created_at', 'desc')->take(10)->get();

        foreach ($tags as $tag) {
            $currentStatus = $tag->status;
            $sqlServerStatus = $this->fetchSqlServerStatus($tag->tag);

            if ($sqlServerStatus && $currentStatus !== $sqlServerStatus) {
                $tag->status = $sqlServerStatus;
                $tag->booked = "ReBooked";
                $tag->save();

                Log::info("Updated tag {$tag->tag} status from {$currentStatus} to {$sqlServerStatus}");
            }
        }

        return redirect()->back()->with('message', 'Tag status check and update completed');
    }
}