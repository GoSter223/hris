<?php

namespace App\Http\Controllers\kepegawaian\master_data;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGelarBelakangRequest;
use App\Http\Requests\UpdateGelarBelakangRequest;
use App\Models\kepegawaian\master_data\GelarBelakang;

class GelarBelakangController extends Controller
{
    private $gelarBelakang;

    public function __construct(GelarBelakang $gelarBelakang)
    {
        $this->gelarBelakang = $gelarBelakang;
    }

    public function index()
    {
        return view('kepegawaian.master-data.gelar-belakang.index', ['data' => $this->gelarBelakang->getAllData()]);
    }

    public function create()
    {
        return view('kepegawaian.master-data.gelar-belakang.create');
    }

    public function store(StoreGelarBelakangRequest $request)
    {
        try {
            $this->gelarBelakang->create($request->validated());
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal tambah Gelar Belakang');
        }
        return redirect()->route('gelar-belakang.index')->with('success', 'Berhasil tambah Gelar Belakang');
    }

    public function edit(GelarBelakang $gelar_belakang)
    {
        return view('kepegawaian.master-data.gelar-belakang.edit', ['gelarBelakang' => $gelar_belakang]);
    }

    public function update(UpdateGelarBelakangRequest $request, GelarBelakang $gelar_belakang)
    {
        try {
            $gelar_belakang->update($request->validated());
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal ubah Gelar Belakang');
        }
        return redirect()->route('gelar-belakang.index')->with('success', 'Berhasil ubah Gelar Belakang');
    }

    public function destroy(GelarBelakang $gelar_belakang)
    {
        $gelar_belakang->delete();
        return redirect()->route('gelar-belakang.index')->with('success', 'Berhasil hapus Gelar Belakang');
    }
}


