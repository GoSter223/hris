<?php

namespace App\Http\Controllers\kepegawaian\master_data;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreJenisPendidikanRequest;
use App\Http\Requests\UpdateJenisPendidikanRequest;
use App\Models\kepegawaian\master_data\JenisPendidikan;

class JenisPendidikanController extends Controller
{
    private $jenisPendidikan;

    public function __construct(JenisPendidikan $jenisPendidikan)
    {
        $this->jenisPendidikan = $jenisPendidikan;
    }

    public function index()
    {
        return view('kepegawaian.master-data.jenis-pendidikan.index', ['data' => $this->jenisPendidikan->getAllData()]);
    }

    public function create()
    {
        return view('kepegawaian.master-data.jenis-pendidikan.create');
    }

    public function store(StoreJenisPendidikanRequest $request)
    {
        try {
            $this->jenisPendidikan->create($request->validated());
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal tambah Jenis Pendidikan');
        }
        return redirect()->route('jenis-pendidikan.index')->with('success', 'Berhasil tambah Jenis Pendidikan');
    }

    public function edit(JenisPendidikan $jenis_pendidikan)
    {
        return view('kepegawaian.master-data.jenis-pendidikan.edit', ['jenisPendidikan' => $jenis_pendidikan]);
    }

    public function update(UpdateJenisPendidikanRequest $request, JenisPendidikan $jenis_pendidikan)
    {
        try {
            $jenis_pendidikan->update($request->validated());
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal ubah Jenis Pendidikan');
        }
        return redirect()->route('jenis-pendidikan.index')->with('success', 'Berhasil ubah Jenis Pendidikan');
    }

    public function destroy(JenisPendidikan $jenis_pendidikan)
    {
        $jenis_pendidikan->delete();
        return redirect()->route('jenis-pendidikan.index')->with('success', 'Berhasil hapus Jenis Pendidikan');
    }
}



