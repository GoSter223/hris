<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RiwayatKalkulasiPajak;

class SptTahunanController extends Controller
{
    public function index()
    {
        $data = [
            'riwayatKalkulasiPajak' => RiwayatKalkulasiPajak::all(),
        ];

        return view('perpajakan.spt_tahunan.index', $data);
    }
}
