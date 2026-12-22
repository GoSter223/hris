<?php

namespace App\Http\Controllers\kepegawaian\master_data;

use App\Http\Controllers\Controller;
use App\Models\kepegawaian\master_data\JenisAsuransi;
use Illuminate\Http\Request;

class JenisAsuransiController extends Controller
{
    private $jenisAsuransi;

    public function __construct(JenisAsuransi $jenisAsuransi)
    {
        $this->jenisAsuransi = $jenisAsuransi;
    }

    public function index()
    {
        return view('kepegawaian.master-data.jenis-asuransi.index', ['data' => $this->jenisAsuransi->getAllData()]);
    }

    public function create()
    {
        return view('kepegawaian.master-data.jenis-asuransi.create');
    }

    public function store(Request $request)
    {
        $request->validate(['kode' => 'required|string|max:10', 'name' => 'required|string|max:255']);
        $this->jenisAsuransi->create($request->only('kode', 'name'));
        return redirect()->route('jenis-asuransi.index')->with('success', 'Berhasil tambah Jenis Asuransi');
    }

    public function edit(JenisAsuransi $jenis_asuransi)
    {
        return view('kepegawaian.master-data.jenis-asuransi.edit', ['jenisAsuransi' => $jenis_asuransi]);
    }

    public function update(Request $request, JenisAsuransi $jenis_asuransi)
    {
        $request->validate(['kode' => 'required|string|max:10', 'name' => 'required|string|max:255']);
        $jenis_asuransi->update($request->only('kode', 'name'));
        return redirect()->route('jenis-asuransi.index')->with('success', 'Berhasil ubah Jenis Asuransi');
    }

    public function destroy(JenisAsuransi $jenis_asuransi)
    {
        $jenis_asuransi->delete();
        return redirect()->route('jenis-asuransi.index')->with('success', 'Berhasil hapus Jenis Asuransi');
    }
}


