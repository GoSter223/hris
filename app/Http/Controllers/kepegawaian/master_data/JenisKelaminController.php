<?php

namespace App\Http\Controllers\kepegawaian\master_data;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreJenisKelaminRequest;
use App\Http\Requests\UpdateJenisKelaminRequest;
use App\Models\kepegawaian\master_data\JenisKelamin;

class JenisKelaminController extends Controller
{
    private $jenisKelamin;

    public function __construct(JenisKelamin $jenisKelamin)
    {
        $this->jenisKelamin = $jenisKelamin;
    }

    public function index()
    {
        return view('kepegawaian.master-data.jenis-kelamin.index', ['data' => $this->jenisKelamin->getAllData()]);
    }

    public function create()
    {
        return view('kepegawaian.master-data.jenis-kelamin.create');
    }

    public function store(StoreJenisKelaminRequest $request)
    {
        try {
            $this->jenisKelamin->create($request->validated());
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal tambah Jenis Kelamin');
        }
        return redirect()->route('jenis-kelamin.index')->with('success', 'Berhasil tambah Jenis Kelamin');
    }

    public function edit(JenisKelamin $jenis_kelamin)
    {
        return view('kepegawaian.master-data.jenis-kelamin.edit', ['jenisKelamin' => $jenis_kelamin]);
    }

    public function update(UpdateJenisKelaminRequest $request, JenisKelamin $jenis_kelamin)
    {
        try {
            $jenis_kelamin->update($request->validated());
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal ubah Jenis Kelamin');
        }
        return redirect()->route('jenis-kelamin.index')->with('success', 'Berhasil ubah Jenis Kelamin');
    }

    public function destroy(JenisKelamin $jenis_kelamin)
    {
        $jenis_kelamin->delete();
        return redirect()->route('jenis-kelamin.index')->with('success', 'Berhasil hapus Jenis Kelamin');
    }
}



