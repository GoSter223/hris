<?php

namespace App\Http\Controllers\kepegawaian\master_data;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreJenisAlamatRequest;
use App\Http\Requests\UpdateJenisAlamatRequest;
use App\Models\kepegawaian\master_data\JenisAlamat;

class JenisAlamatController extends Controller
{
    private $jenisAlamat;

    public function __construct(JenisAlamat $jenisAlamat)
    {
        $this->jenisAlamat = $jenisAlamat;
    }

    public function index()
    {
        return view('kepegawaian.master-data.jenis-alamat.index', ['data' => $this->jenisAlamat->getAllData()]);
    }

    public function create()
    {
        return view('kepegawaian.master-data.jenis-alamat.create');
    }

    public function store(StoreJenisAlamatRequest $request)
    {
        try {
            $this->jenisAlamat->create($request->validated());
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal tambah Jenis Alamat');
        }
        return redirect()->route('jenis-alamat.index')->with('success', 'Berhasil tambah Jenis Alamat');
    }

    public function edit(JenisAlamat $jenis_alamat)
    {
        return view('kepegawaian.master-data.jenis-alamat.edit', ['jenisAlamat' => $jenis_alamat]);
    }

    public function update(UpdateJenisAlamatRequest $request, JenisAlamat $jenis_alamat)
    {
        try {
            $jenis_alamat->update($request->validated());
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal ubah Jenis Alamat');
        }
        return redirect()->route('jenis-alamat.index')->with('success', 'Berhasil ubah Jenis Alamat');
    }

    public function destroy(JenisAlamat $jenis_alamat)
    {
        $jenis_alamat->delete();
        return redirect()->route('jenis-alamat.index')->with('success', 'Berhasil hapus Jenis Alamat');
    }
}



