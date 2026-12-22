<?php

namespace App\Http\Controllers\kepegawaian\master_data;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGelarDepanRequest;
use App\Http\Requests\UpdateGelarDepanRequest;
use App\Models\kepegawaian\master_data\GelarDepan;

class GelarDepanController extends Controller
{
    private $gelarDepan;

    public function __construct(GelarDepan $gelarDepan)
    {
        $this->gelarDepan = $gelarDepan;
    }

    public function index()
    {
        return view('kepegawaian.master-data.gelar-depan.index', ['data' => $this->gelarDepan->getAllData()]);
    }

    public function create()
    {
        return view('kepegawaian.master-data.gelar-depan.create');
    }

    public function store(StoreGelarDepanRequest $request)
    {
        try {
            $this->gelarDepan->create($request->validated());
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal tambah Gelar Depan');
        }
        return redirect()->route('gelar-depan.index')->with('success', 'Berhasil tambah Gelar Depan');
    }

    public function edit(GelarDepan $gelar_depan)
    {
        return view('kepegawaian.master-data.gelar-depan.edit', ['gelarDepan' => $gelar_depan]);
    }

    public function update(UpdateGelarDepanRequest $request, GelarDepan $gelar_depan)
    {
        try {
            $gelar_depan->update($request->validated());
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal ubah Gelar Depan');
        }
        return redirect()->route('gelar-depan.index')->with('success', 'Berhasil ubah Gelar Depan');
    }

    public function destroy(GelarDepan $gelar_depan)
    {
        $gelar_depan->delete();
        return redirect()->route('gelar-depan.index')->with('success', 'Berhasil hapus Gelar Depan');
    }
}


