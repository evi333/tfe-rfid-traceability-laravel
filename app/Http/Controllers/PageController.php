<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index()
    {
        return view('index');
    }

    public function overview()
    {
        return view('overview');
    }

    public function moreTags()
    {
        return view('moretags');
    }
}