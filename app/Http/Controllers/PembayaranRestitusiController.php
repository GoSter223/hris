<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PembayaranRestitusiController extends Controller
{
    public function index()
    {
        return view('sppd.pembayaran_restitusi.index');
    }
}
