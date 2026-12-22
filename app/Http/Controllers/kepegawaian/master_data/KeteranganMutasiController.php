<?php

namespace App\Http\Controllers\kepegawaian\master_data;

use App\Http\Controllers\Controller;
use App\Models\kepegawaian\master_data\KeteranganMutasi;
use Illuminate\Http\Request;

class KeteranganMutasiController extends Controller
{
    private $keteranganMutasi;

    public function __construct(KeteranganMutasi $keteranganMutasi)
    {
        $this->keteranganMutasi = $keteranganMutasi;
    }

    public function index()
    {
        return view('kepegawaian.master-data.keterangan-mutasi.index', ['data' => $this->keteranganMutasi->getAllData()]);
    }

    public function create()
    {
        return view('kepegawaian.master-data.keterangan-mutasi.create');
    }

    public function store(Request $request)
    {
        $request->validate(['kode' => 'required|string|max:10', 'name' => 'required|string|max:255']);
        $this->keteranganMutasi->create($request->only('kode', 'name'));
        return redirect()->route('keterangan-mutasi.index')->with('success', 'Berhasil tambah Keterangan Mutasi');
    }

    public function edit(KeteranganMutasi $keterangan_mutasi)
    {
        return view('kepegawaian.master-data.keterangan-mutasi.edit', ['keteranganMutasi' => $keterangan_mutasi]);
    }

    public function update(Request $request, KeteranganMutasi $keterangan_mutasi)
    {
        $request->validate(['kode' => 'required|string|max:10', 'name' => 'required|string|max:255']);
        $keterangan_mutasi->update($request->only('kode', 'name'));
        return redirect()->route('keterangan-mutasi.index')->with('success', 'Berhasil ubah Keterangan Mutasi');
    }

    public function destroy(KeteranganMutasi $keterangan_mutasi)
    {
        $keterangan_mutasi->delete();
        return redirect()->route('keterangan-mutasi.index')->with('success', 'Berhasil hapus Keterangan Mutasi');
    }
}


