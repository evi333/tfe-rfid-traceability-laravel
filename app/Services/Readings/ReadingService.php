<?php

namespace App\Services\Readings;

use App\Models\Reading;
use App\Services\Production\ProductionStatusService;
use Illuminate\Support\Facades\Log;

class ReadingService
{
    public function __construct(
        private readonly ProductionStatusService $productionStatusService
    ) {
    }

    /**
     * Processes one RFID tag:
     * - avoids duplicated reads in a short time window;
     * - queries the production database;
     * - classifies the piece;
     * - stores the result in SQLite.
     */
    public function processTag(string $tag): ?Reading
    {
        $tag = trim($tag);

        if ($tag === '') {
            return null;
        }

        if ($this->wasRecentlyProcessed($tag)) {
            Log::info('Duplicated RFID read ignored', [
                'tag' => $tag,
            ]);

            return null;
        }

        $productionData = $this->productionStatusService->findLatestByTag($tag);

        if ($productionData === null) {
            return Reading::create([
                'tag' => $tag,
                'status' => 'UNKNOWN',
                'painted_number' => null,
                'material_number' => null,
                'geometry' => null,
                'color' => null,
                'booked' => 'Error',
                'control' => 'No production data found',
            ]);
        }

        $status = trim((string) $productionData->status);
        $normalizedStatus = mb_strtolower($status);

        $isRegisteredAsScrap = in_array($normalizedStatus, [
            'as',
            'ausschuss',
        ], true);

        return Reading::create([
            'tag' => $tag,
            'status' => $status,
            'painted_number' => null,
            'material_number' => $productionData->material ?? null,
            'geometry' => $productionData->charge ?? null,
            'color' => null,
            'booked' => $isRegisteredAsScrap ? 'Booked' : 'Not Booked',
            'control' => $isRegisteredAsScrap
                ? 'Piece registered as scrap'
                : 'Piece not registered as scrap',
        ]);
    }

    /**
     * Avoids storing the same tag repeatedly while it remains inside the antenna field.
     */
    private function wasRecentlyProcessed(string $tag): bool
    {
        $seconds = config('rfid.duplicate_window_seconds', 10);

        return Reading::where('tag', $tag)
            ->where('created_at', '>=', now()->subSeconds($seconds))
            ->exists();
    }
}