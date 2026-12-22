<?php

namespace App\Http\Controllers;

use App\Models\Sppd;
use Illuminate\Http\Request;

class SppdSiapBayarController extends Controller
{
    public function index()
    {
        $data = [
            'sppdList' => Sppd::all(),
        ];

        return view('sppd.sppd_siap_bayar.index', $data);
    }
}
