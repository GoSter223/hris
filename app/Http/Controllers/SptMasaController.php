<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RiwayatKalkulasiPajak;

class SptMasaController extends Controller
{
    public function index()
    {
        $data = [
            'riwayatKalkulasiPajak' => RiwayatKalkulasiPajak::all(),
        ];

        return view('perpajakan.spt_masa.index', $data);
    }
}
