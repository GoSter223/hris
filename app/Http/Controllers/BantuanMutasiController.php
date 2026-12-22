<?php

namespace App\Http\Controllers;

use App\Models\StatusKawin;
use Illuminate\Http\Request;
use App\Models\BantuanMutasi;

class BantuanMutasiController extends Controller
{
    public function index()
    {
        $data = [
            'bantuanMutasi' => BantuanMutasi::all()
        ];
        return view('sppd.bantuan_mutasi.index', $data);
    }

    public function create()
    {
        $data = [
            'statusKawin' => StatusKawin::all()
        ];
        return view('sppd.bantuan_mutasi.create', $data);
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'jarak_awal' => 'required|string',
            'jarak_akhir' => 'required|string',
            'status_kawin_id' => 'required|exists:status_kawin,id',
            'tarif' => 'required|numeric',
            'level_1' => 'required|numeric',
            'level_2' => 'required|numeric',
            'level_3' => 'required|numeric',
            'level_4' => 'required|numeric',
            'level_5' => 'required|numeric',
            'level_6' => 'required|numeric',
            'level_7' => 'required|numeric',
        ], [
            'jarak_awal.required' => 'Jarak Awal harus diisi',
            'jarak_akhir.required' => 'Jarak Akhir harus diisi',
            'status_kawin_id.required' => 'Status Kawin harus dipilih',
            'tarif.required' => 'Tarif harus diisi',
            'level_1.required' => 'Level 1 harus diisi',
            'level_2.required' => 'Level 2 harus diisi',
            'level_3.required' => 'Level 3 harus diisi',
            'level_4.required' => 'Level 4 harus diisi',
            'level_5.required' => 'Level 5 harus diisi',
            'level_6.required' => 'Level 6 harus diisi',
            'level_7.required' => 'Level 7 harus diisi',
        ]);

        BantuanMutasi::create($request->all());

        return redirect()->route('bantuanMutasi')->with('success', 'Bantuan Mutasi created successfully.');
    }

    public function edit($id)
    {
        $data = [
            'bantuanMutasi' => BantuanMutasi::findOrFail($id),
            'statusKawin' => StatusKawin::all()
        ];
        return view('sppd.bantuan_mutasi.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'jarak_awal' => 'required|string',
            'jarak_akhir' => 'required|string',
            'status_kawin_id' => 'required|exists:status_kawin,id',
            'tarif' => 'required|numeric',
            'level_1' => 'required|numeric',
            'level_2' => 'required|numeric',
            'level_3' => 'required|numeric',
            'level_4' => 'required|numeric',
            'level_5' => 'required|numeric',
            'level_6' => 'required|numeric',
            'level_7' => 'required|numeric',
        ], [
            'jarak_awal.required' => 'Jarak Awal harus diisi',
            'jarak_akhir.required' => 'Jarak Akhir harus diisi',
            'status_kawin_id.required' => 'Status Kawin harus dipilih',
            'tarif.required' => 'Tarif harus diisi',
            'level_1.required' => 'Level 1 harus diisi',
            'level_2.required' => 'Level 2 harus diisi',
            'level_3.required' => 'Level 3 harus diisi',
            'level_4.required' => 'Level 4 harus diisi',
            'level_5.required' => 'Level 5 harus diisi',
            'level_6.required' => 'Level 6 harus diisi',
            'level_7.required' => 'Level 7 harus diisi',
        ]);

        BantuanMutasi::findOrFail($id)->update($request->all());

        return redirect()->route('bantuanMutasi')->with('success', 'Bantuan Mutasi updated successfully.');
    }

    public function destroy($id)
    {
        BantuanMutasi::findOrFail($id)->delete();

        return redirect()->route('bantuanMutasi')->with('success', 'Bantuan Mutasi deleted successfully.');
    }
}
