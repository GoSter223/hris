<?php

namespace App\Http\Controllers\kepegawaian\master_data;

use App\Http\Controllers\Controller;
use App\Models\kepegawaian\master_data\PosisiKunci;
use Illuminate\Http\Request;

class PosisiKunciController extends Controller
{
    private $posisiKunci;

    public function __construct(PosisiKunci $posisiKunci)
    {
        $this->posisiKunci = $posisiKunci;
    }

    public function index()
    {
        return view('kepegawaian.master-data.posisi-kunci.index', ['data' => $this->posisiKunci->getAllData()]);
    }

    public function create()
    {
        return view('kepegawaian.master-data.posisi-kunci.create');
    }

    public function store(Request $request)
    {
        $request->validate(['kode' => 'required|string|max:10', 'label' => 'required|string|max:160']);
        $this->posisiKunci->create($request->only('kode', 'label'));
        return redirect()->route('posisi-kunci.index')->with('success', 'Berhasil tambah Posisi Kunci');
    }

    public function edit(PosisiKunci $posisi_kunci)
    {
        return view('kepegawaian.master-data.posisi-kunci.edit', ['posisiKunci' => $posisi_kunci]);
    }

    public function update(Request $request, PosisiKunci $posisi_kunci)
    {
        $request->validate(['kode' => 'required|string|max:10', 'label' => 'required|string|max:160']);
        $posisi_kunci->update($request->only('kode', 'label'));
        return redirect()->route('posisi-kunci.index')->with('success', 'Berhasil ubah Posisi Kunci');
    }

    public function destroy(PosisiKunci $posisi_kunci)
    {
        $posisi_kunci->delete();
        return redirect()->route('posisi-kunci.index')->with('success', 'Berhasil hapus Posisi Kunci');
    }
}


