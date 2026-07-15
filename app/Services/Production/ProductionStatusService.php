<?php

namespace App\Services\Production;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class ProductionStatusService
{
    /**
     * Returns the latest production information for a given RFID tag.
     */
    public function findLatestByTag(string $tag): ?object
    {
        try {
            $latestChangeDate = DB::connection('production')
                ->table('ContainerObjHistory')
                ->where('logicalId', $tag)
                ->max('changeDate');

            if (!$latestChangeDate) {
                return null;
            }

            return DB::connection('production')
                ->table('ContainerObjHistory')
                ->select([
                    'logicalId',
                    'status',
                    'charge',
                    'material',
                    'changeDate',
                ])
                ->where('logicalId', $tag)
                ->where('changeDate', $latestChangeDate)
                ->first();

        } catch (Throwable $exception) {
            Log::error('Error querying production database', [
                'tag' => $tag,
                'message' => $exception->getMessage(),
            ]);

            return null;
        }
    }
}