<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RestitusiController extends Controller
{
    public function index()
    {
        return view('sppd.restitusi.index');
    }
}
