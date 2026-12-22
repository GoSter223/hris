<?php

namespace App\Http\Controllers\kepegawaian\master_data;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGolDarahRequest;
use App\Http\Requests\UpdateGolDarahRequest;
use App\Models\kepegawaian\master_data\GolDarah;

class GolDarahController extends Controller
{
    private $golDarah;

    public function __construct(GolDarah $golDarah)
    {
        $this->golDarah = $golDarah;
    }

    public function index()
    {
        return view('kepegawaian.master-data.gol-darah.index', ['data' => $this->golDarah->getAllData()]);
    }

    public function create()
    {
        return view('kepegawaian.master-data.gol-darah.create');
    }

    public function store(StoreGolDarahRequest $request)
    {
        try {
            $this->golDarah->create($request->validated());
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal tambah Golongan Darah');
        }
        return redirect()->route('gol-darah.index')->with('success', 'Berhasil tambah Golongan Darah');
    }

    public function edit(GolDarah $gol_darah)
    {
        return view('kepegawaian.master-data.gol-darah.edit', ['golDarah' => $gol_darah]);
    }

    public function update(UpdateGolDarahRequest $request, GolDarah $gol_darah)
    {
        try {
            $gol_darah->update($request->validated());
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal ubah Golongan Darah');
        }
        return redirect()->route('gol-darah.index')->with('success', 'Berhasil ubah Golongan Darah');
    }

    public function destroy(GolDarah $gol_darah)
    {
        $gol_darah->delete();
        return redirect()->route('gol-darah.index')->with('success', 'Berhasil hapus Golongan Darah');
    }
}



