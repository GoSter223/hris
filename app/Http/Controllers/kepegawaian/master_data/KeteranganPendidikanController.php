<?php

namespace App\Http\Controllers\kepegawaian\master_data;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreKeteranganPendidikanRequest;
use App\Http\Requests\UpdateKeteranganPendidikanRequest;
use App\Models\kepegawaian\master_data\KeteranganPendidikan;

class KeteranganPendidikanController extends Controller
{
    private $keteranganPendidikan;

    public function __construct(KeteranganPendidikan $keteranganPendidikan)
    {
        $this->keteranganPendidikan = $keteranganPendidikan;
    }

    public function index()
    {
        return view('kepegawaian.master-data.keterangan-pendidikan.index', ['data' => $this->keteranganPendidikan->getAllData()]);
    }

    public function create()
    {
        return view('kepegawaian.master-data.keterangan-pendidikan.create');
    }

    public function store(StoreKeteranganPendidikanRequest $request)
    {
        try {
            $this->keteranganPendidikan->create($request->validated());
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal tambah Keterangan Pendidikan');
        }
        return redirect()->route('keterangan-pendidikan.index')->with('success', 'Berhasil tambah Keterangan Pendidikan');
    }

    public function edit(KeteranganPendidikan $keterangan_pendidikan)
    {
        return view('kepegawaian.master-data.keterangan-pendidikan.edit', ['keteranganPendidikan' => $keterangan_pendidikan]);
    }

    public function update(UpdateKeteranganPendidikanRequest $request, KeteranganPendidikan $keterangan_pendidikan)
    {
        try {
            $keterangan_pendidikan->update($request->validated());
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal ubah Keterangan Pendidikan');
        }
        return redirect()->route('keterangan-pendidikan.index')->with('success', 'Berhasil ubah Keterangan Pendidikan');
    }

    public function destroy(KeteranganPendidikan $keterangan_pendidikan)
    {
        $keterangan_pendidikan->delete();
        return redirect()->route('keterangan-pendidikan.index')->with('success', 'Berhasil hapus Keterangan Pendidikan');
    }
}



