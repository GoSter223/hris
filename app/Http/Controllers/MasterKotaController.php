<?php

namespace App\Http\Controllers;

use App\Models\MasterKota;
use Illuminate\Http\Request;

class MasterKotaController extends Controller
{
    public function index()
    {
        $data = [
            'masterKota' => MasterKota::all()
        ];
        return view('sppd.master_kota.index', $data);
    }

    public function create()
    {
        return view('sppd.master_kota.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kota' => 'required|string|max:255',
        ], [
            'nama_kota.required' => 'Nama kota harus diisi.',
            'nama_kota.string' => 'Nama kota harus berupa teks.',
            'nama_kota.max' => 'Nama kota tidak boleh lebih dari 255 karakter.',
        ]);

        MasterKota::create($request->all());

        return redirect()->route('masterKota')->with('success', 'Kota berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $masterKota = MasterKota::findOrFail($id);
        return view('sppd.master_kota.edit', compact('masterKota'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kota' => 'required|string|max:255',
        ], [
            'nama_kota.required' => 'Nama kota harus diisi.',
            'nama_kota.string' => 'Nama kota harus berupa teks.',
            'nama_kota.max' => 'Nama kota tidak boleh lebih dari 255 karakter.',
        ]);

        $masterKota = MasterKota::findOrFail($id);
        $masterKota->update($request->all());

        return redirect()->route('masterKota')->with('success', 'Kota berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $masterKota = MasterKota::findOrFail($id);
        $masterKota->delete();

        return redirect()->route('masterKota')->with('success', 'Kota berhasil dihapus.');
    }
}
