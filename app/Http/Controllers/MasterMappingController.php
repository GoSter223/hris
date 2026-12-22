<?php

namespace App\Http\Controllers;

use App\Models\MasterMappingAkun;
use Illuminate\Http\Request;

class MasterMappingController extends Controller
{
    public function index()
    {
        $data = [
            'masterMapping' => MasterMappingAkun::all()
        ];

        return view('perpajakan.master_mapping.index', $data);
    }

    public function edit(MasterMappingAkun $masterMapping)
    {
        return view('perpajakan.master_mapping.edit', compact('masterMapping'));
    }

    public function update(Request $request, MasterMappingAkun $masterMapping)
    {
        $request->validate([
            'kolom' => 'required|string|max:255',
            'kode_akun' => 'required|string|max:255|unique:master_mapping_akun,kode_akun,' . $masterMapping->id,
            'uraian' => 'required|string',
            'item_no' => 'nullable|string|max:255',
        ], [
            'kolom.required' => 'Kolom is required.',
            'kode_akun.required' => 'Kode Akun is required.',
            'uraian.required' => 'Uraian is required.',
            'item_no.max' => 'Item No must not exceed 255 characters.',
            'item_no.required' => 'Item No is required.',
            'item_no.string' => 'Item No must be a string.',
            'item_no.max' => 'Item No must not exceed 255 characters.',
            'kode_akun.unique' => 'Kode Akun must be unique.'
        ]);

        $masterMapping->update($request->all());

        return redirect()->route('masterMapping')->with('success', 'Master Mapping updated successfully.');
    }

    public function destroy(MasterMappingAkun $masterMapping)
    {
        $masterMapping->delete();

        return redirect()->route('masterMapping')->with('success', 'Master Mapping deleted successfully.');
    }
}
