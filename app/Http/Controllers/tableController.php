<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Readings;

class tableController extends Controller
{
    public function getReadings()
    {
        try {
            $readings = Readings::orderBy('created_at', 'desc')->take(10)->get(['tag', 'created_at', 'geometry', 'status', 'booked', 'material_number']);
            return response()->json($readings);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}