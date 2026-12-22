<?php

namespace App\Http\Controllers\kepegawaian\master_data;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProvinsiRequest;
use App\Http\Requests\UpdateProvinsiRequest;
use App\Models\kepegawaian\master_data\Provinsi;

class ProvinsiController extends Controller
{
    private $provinsi;

    public function __construct(Provinsi $provinsi)
    {
        $this->provinsi = $provinsi;
    }

    public function index()
    {
        return view('kepegawaian.master-data.provinsi.index', ['data' => $this->provinsi->getAllData()]);
    }

    public function create()
    {
        return view('kepegawaian.master-data.provinsi.create');
    }

    public function store(StoreProvinsiRequest $request)
    {
        try {
            $this->provinsi->create($request->validated());
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal tambah Provinsi');
        }
        return redirect()->route('provinsi.index')->with('success', 'Berhasil tambah Provinsi');
    }

    public function edit(Provinsi $provinsi)
    {
        return view('kepegawaian.master-data.provinsi.edit', ['provinsi' => $provinsi]);
    }

    public function update(UpdateProvinsiRequest $request, Provinsi $provinsi)
    {
        try {
            $provinsi->update($request->validated());
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal ubah Provinsi');
        }
        return redirect()->route('provinsi.index')->with('success', 'Berhasil ubah Provinsi');
    }

    public function destroy(Provinsi $provinsi)
    {
        $provinsi->delete();
        return redirect()->route('provinsi.index')->with('success', 'Berhasil hapus Provinsi');
    }
}



