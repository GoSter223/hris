<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RiwayatKalkulasiPajak;

class BebanPphController extends Controller
{
    public function index()
    {
        $data = [
            'riwayatKalkulasiPajak' => RiwayatKalkulasiPajak::all(),
        ];

        return view('perpajakan.beban_pph.index', $data);
    }
}
