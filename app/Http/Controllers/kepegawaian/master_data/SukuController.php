<?php

namespace App\Http\Controllers\kepegawaian\master_data;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSukuRequest;
use App\Http\Requests\UpdateSukuRequest;
use App\Models\kepegawaian\master_data\Suku;

class SukuController extends Controller
{
    private $suku;

    public function __construct(Suku $suku)
    {
        $this->suku = $suku;
    }

    public function index()
    {
        return view('kepegawaian.master-data.suku.index', ['data' => $this->suku->getAllData()]);
    }

    public function create()
    {
        return view('kepegawaian.master-data.suku.create');
    }

    public function store(StoreSukuRequest $request)
    {
        try {
            $this->suku->create($request->validated());
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal tambah Suku');
        }
        return redirect()->route('suku.index')->with('success', 'Berhasil tambah Suku');
    }

    public function edit(Suku $suku)
    {
        return view('kepegawaian.master-data.suku.edit', ['suku' => $suku]);
    }

    public function update(UpdateSukuRequest $request, Suku $suku)
    {
        try {
            $suku->update($request->validated());
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal ubah Suku');
        }
        return redirect()->route('suku.index')->with('success', 'Berhasil ubah Suku');
    }

    public function destroy(Suku $suku)
    {
        $suku->delete();
        return redirect()->route('suku.index')->with('success', 'Berhasil hapus Suku');
    }
}



