<?php

namespace App\Http\Controllers\kepegawaian\master_data;

use App\Http\Controllers\Controller;
use App\Models\kepegawaian\master_data\Kabupaten;
use Illuminate\Http\Request;
use App\Models\kepegawaian\master_data\Provinsi;

class KabupatenController extends Controller
{
    private $kabupaten;

    public function __construct(Kabupaten $kabupaten)
    {
        $this->kabupaten = $kabupaten;
    }

    public function index()
    {
        return view('kepegawaian.master-data.kabupaten.index', ['data' => $this->kabupaten->getAllData()]);
    }

    public function create()
    {
        $provinsi = Provinsi::orderBy('nama_provinsi')->get(['id_provinsi', 'nama_provinsi']);
        return view('kepegawaian.master-data.kabupaten.create', compact('provinsi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kabupaten' => 'required|string|max:4',
            'id_provinsi' => 'required|string|max:3',
            'nama_kabupaten' => 'required|string|max:200',
        ]);
        $this->kabupaten->create($request->only('id_kabupaten', 'id_provinsi', 'nama_kabupaten'));
        return redirect()->route('kabupaten.index')->with('success', 'Berhasil tambah Kabupaten/Kota');
    }

    public function edit(Kabupaten $kabupaten)
    {
        $provinsi = Provinsi::orderBy('nama_provinsi')->get(['id_provinsi', 'nama_provinsi']);
        return view('kepegawaian.master-data.kabupaten.edit', compact('kabupaten', 'provinsi'));
    }

    public function update(Request $request, Kabupaten $kabupaten)
    {
        $request->validate([
            'id_kabupaten' => 'required|string|max:4',
            'id_provinsi' => 'required|string|max:3',
            'nama_kabupaten' => 'required|string|max:200',
        ]);
        $kabupaten->update($request->only('id_kabupaten', 'id_provinsi', 'nama_kabupaten'));
        return redirect()->route('kabupaten.index')->with('success', 'Berhasil ubah Kabupaten/Kota');
    }

    public function destroy(Kabupaten $kabupaten)
    {
        $kabupaten->delete();
        return redirect()->route('kabupaten.index')->with('success', 'Berhasil hapus Kabupaten/Kota');
    }
}


