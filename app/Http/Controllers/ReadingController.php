<?php

namespace App\Http\Controllers;

use App\Models\Reading;
use Illuminate\Http\JsonResponse;

class ReadingController extends Controller
{
    public function latest(): JsonResponse
    {
        $readings = Reading::query()
            ->latest()
            ->take(20)
            ->get();

        return response()->json($readings);
    }
}