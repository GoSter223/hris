<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\ListPajak;
use App\Models\DataPegawai;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ListPajakController extends Controller
{
    public function index()
    {
        $data = [
            'listPajak' => ListPajak::all(),
        ];

        return view('perpajakan.list_pajak.index', $data);
    }

    public function create()
    {
        $data = [
            'pegawai' => DataPegawai::all(),
        ];
        return view('perpajakan.list_pajak.create', $data);
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'pegawai_id' => 'required|exists:data_pegawai_organikplnt,id',
        ]);
        // dd($request->all());
        ListPajak::create([
            'data_pegawai_organikplnt_id' => $request->pegawai_id,
        ]);

        return redirect()->route('listPajak')->with('success', 'Data berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $listPajak = ListPajak::findOrFail($id);
        $listPajak->delete();

        return redirect()->route('listPajak')->with('success', 'Data berhasil dihapus.');
    }
}
