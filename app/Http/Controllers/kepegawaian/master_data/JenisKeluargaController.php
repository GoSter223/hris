<?php

namespace App\Http\Controllers\kepegawaian\master_data;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreJenisKeluargaRequest;
use App\Http\Requests\UpdateJenisKeluargaRequest;
use App\Models\kepegawaian\master_data\JenisKeluarga;

class JenisKeluargaController extends Controller
{
    private $jenisKeluarga;

    public function __construct(JenisKeluarga $jenisKeluarga)
    {
        $this->jenisKeluarga = $jenisKeluarga;
    }

    public function index()
    {
        return view('kepegawaian.master-data.jenis-keluarga.index', ['data' => $this->jenisKeluarga->getAllData()]);
    }

    public function create()
    {
        return view('kepegawaian.master-data.jenis-keluarga.create');
    }

    public function store(StoreJenisKeluargaRequest $request)
    {
        try {
            $this->jenisKeluarga->create($request->validated());
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal tambah Jenis Keluarga');
        }
        return redirect()->route('jenis-keluarga.index')->with('success', 'Berhasil tambah Jenis Keluarga');
    }

    public function edit(JenisKeluarga $jenis_keluarga)
    {
        return view('kepegawaian.master-data.jenis-keluarga.edit', ['jenisKeluarga' => $jenis_keluarga]);
    }

    public function update(UpdateJenisKeluargaRequest $request, JenisKeluarga $jenis_keluarga)
    {
        try {
            $jenis_keluarga->update($request->validated());
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal ubah Jenis Keluarga');
        }
        return redirect()->route('jenis-keluarga.index')->with('success', 'Berhasil ubah Jenis Keluarga');
    }

    public function destroy(JenisKeluarga $jenis_keluarga)
    {
        $jenis_keluarga->delete();
        return redirect()->route('jenis-keluarga.index')->with('success', 'Berhasil hapus Jenis Keluarga');
    }
}



