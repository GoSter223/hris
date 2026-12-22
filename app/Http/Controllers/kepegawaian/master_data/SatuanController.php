<?php

namespace App\Http\Controllers\kepegawaian\master_data;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSatuanRequest;
use App\Http\Requests\UpdateSatuanRequest;
use App\Models\kepegawaian\master_data\Satuan;

class SatuanController extends Controller
{
    private $satuan;

    public function __construct(Satuan $satuan)
    {
        $this->satuan = $satuan;
    }

    public function index()
    {
        return view('kepegawaian.master-data.satuan.index', ['data' => $this->satuan->getAllData()]);
    }

    public function create()
    {
        return view('kepegawaian.master-data.satuan.create');
    }

    public function store(StoreSatuanRequest $request)
    {
        try {
            $this->satuan->create($request->validated());
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal tambah Satuan Pendidikan');
        }
        return redirect()->route('satuan.index')->with('success', 'Berhasil tambah Satuan Pendidikan');
    }

    public function edit(Satuan $satuan)
    {
        return view('kepegawaian.master-data.satuan.edit', ['satuan' => $satuan]);
    }

    public function update(UpdateSatuanRequest $request, Satuan $satuan)
    {
        try {
            $satuan->update($request->validated());
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal ubah Satuan Pendidikan');
        }
        return redirect()->route('satuan.index')->with('success', 'Berhasil ubah Satuan Pendidikan');
    }

    public function destroy(Satuan $satuan)
    {
        $satuan->delete();
        return redirect()->route('satuan.index')->with('success', 'Berhasil hapus Satuan Pendidikan');
    }
}



