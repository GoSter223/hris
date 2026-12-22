<?php

namespace App\Http\Controllers\Admin\MasterData;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UnitPelaksana; 

class UnitPelaksanaController extends Controller
{
    public function index()
    {
        $unitPelaksana = UnitPelaksana::all();
        return view('admin.master_data.unit_pelaksana.index', compact('unitPelaksana'));
    }

    public function create()
    {
        return view('admin.master_data.unit_pelaksana.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_unit_pelaksana' => 'required|string|max:255|unique:unit_pelaksana',
            'alamat' => 'nullable|string',
            'nomor_telepon' => 'nullable|string|max:20',
        ]);

        UnitPelaksana::create($request->all());

        return redirect()->route('admin.master_data.unit_pelaksana.index')
                         ->with('success', 'Unit Pelaksana berhasil ditambahkan!');
    }

    public function show($id_unit_pelaksana)
    {
        $unitPelaksana = UnitPelaksana::findOrFail($id_unit_pelaksana);
        return view('admin.master_data.unit_pelaksana.show', compact('unitPelaksana'));
    }

    public function edit($id_unit_pelaksana)
    {
        $unitPelaksana = UnitPelaksana::findOrFail($id_unit_pelaksana);
        return view('admin.master_data.unit_pelaksana.edit', compact('unitPelaksana'));
    }

    public function update(Request $request, $id_unit_pelaksana)
    {
        $unitPelaksana = UnitPelaksana::findOrFail($id_unit_pelaksana);

        $request->validate([
            'nama_unit_pelaksana' => 'required|string|max:255|unique:unit_pelaksana,nama_unit_pelaksana,' . $id_unit_pelaksana . ',id_unit_pelaksana',
            'alamat' => 'nullable|string',
            'nomor_telepon' => 'nullable|string|max:20',
        ]);

        $unitPelaksana->update($request->all());

        return redirect()->route('admin.master_data.unit_pelaksana.index')
                         ->with('success', 'Unit Pelaksana berhasil diperbarui!');
    }

    public function destroy($id_unit_pelaksana)
    {
        $unitPelaksana = UnitPelaksana::findOrFail($id_unit_pelaksana);
        $unitPelaksana->delete();

        return redirect()->route('admin.master_data.unit_pelaksana.index')
                         ->with('success', 'Unit Pelaksana berhasil dihapus!');
    }
}
