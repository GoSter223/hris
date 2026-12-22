<?php

namespace App\Http\Controllers\kepegawaian\master_data;

use App\Http\Controllers\Controller;
use App\Models\kepegawaian\master_data\Pekerjaan;
use Illuminate\Http\Request;

class PekerjaanController extends Controller
{
    private $pekerjaan;

    public function __construct(Pekerjaan $pekerjaan)
    {
        $this->pekerjaan = $pekerjaan;
    }

    public function index()
    {
        return view('kepegawaian.master-data.pekerjaan.index', ['data' => $this->pekerjaan->getAllData()]);
    }

    public function create()
    {
        return view('kepegawaian.master-data.pekerjaan.create');
    }

    public function store(Request $request)
    {
        $request->validate(['label' => 'required|string|max:160']);
        $this->pekerjaan->create($request->only('label'));
        return redirect()->route('pekerjaan.index')->with('success', 'Berhasil tambah Pekerjaan');
    }

    public function edit(Pekerjaan $pekerjaan)
    {
        return view('kepegawaian.master-data.pekerjaan.edit', ['pekerjaan' => $pekerjaan]);
    }

    public function update(Request $request, Pekerjaan $pekerjaan)
    {
        $request->validate(['label' => 'required|string|max:160']);
        $pekerjaan->update($request->only('label'));
        return redirect()->route('pekerjaan.index')->with('success', 'Berhasil ubah Pekerjaan');
    }

    public function destroy(Pekerjaan $pekerjaan)
    {
        $pekerjaan->delete();
        return redirect()->route('pekerjaan.index')->with('success', 'Berhasil hapus Pekerjaan');
    }
}



