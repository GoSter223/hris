<?php

namespace App\Http\Controllers;

use App\Models\Sppd;
use Illuminate\Http\Request;

class PembayaranSppdController extends Controller
{
    public function index()
    {
        $data = [
            'sppdList' => Sppd::all(),
        ];
        return view('sppd.pembayaran_sppd.index', $data);
    }
}
