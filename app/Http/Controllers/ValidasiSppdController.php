<?php

namespace App\Http\Controllers;

use App\Models\Sppd;
use Illuminate\Http\Request;

class ValidasiSppdController extends Controller
{
    public function index()
    {
        $data = [
            'sppdList' => Sppd::all(),
        ];

        return view('sppd.validasi_sppd.index', $data);
    }
}
