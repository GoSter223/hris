<?php

namespace App\Http\Controllers;

use App\Models\Sppd;
use Illuminate\Http\Request;

class RincianSppdController extends Controller
{
    public function index()
    {
        $data = [
            'sppdList' => Sppd::all(),
        ];

        return view('sppd.rincian_sppd.index', $data);
    }
}
