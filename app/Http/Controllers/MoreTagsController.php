<?php

namespace App\Http\Controllers;

use App\Models\Readings;
use Illuminate\Http\Request;

class MoreTagsController extends Controller
{
    public function index()
    {
        $readings = Readings::orderBy('created_at', 'desc')->take(10)->get();
        return view('moretags', compact('readings'));
    }
}