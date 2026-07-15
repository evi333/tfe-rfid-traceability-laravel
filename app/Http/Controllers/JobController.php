<?php

namespace App\Http\Controllers;

use App\Jobs\FetchAntennaData;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function dispatchJob(Request $request)
    {
        dispatch(new FetchAntennaData());
        return back()->with('message', 'Job has been dispatched successfully!');
    }
}

