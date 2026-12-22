<?php

namespace App\Http\Controllers\kepegawaian\master_data;

use App\Http\Controllers\Controller;
use App\Models\kepegawaian\master_data\JenjangJabatan;
use Illuminate\Http\Request;

class JenjangJabatanController extends Controller
{
    private $jenjangJabatan;

    public function __construct(JenjangJabatan $jenjangJabatan)
    {
        $this->jenjangJabatan = $jenjangJabatan;
    }

    public function index()
    {
        return view('kepegawaian.master-data.jenjang-jabatan.index', ['data' => $this->jenjangJabatan->getAllData()]);
    }

    public function create()
    {
        return view('kepegawaian.master-data.jenjang-jabatan.create');
    }

    public function store(Request $request)
    {
        $request->validate(['kode' => 'required|string|max:10', 'label' => 'required|string|max:160']);
        $this->jenjangJabatan->create($request->only('kode', 'label'));
        return redirect()->route('jenjang-jabatan.index')->with('success', 'Berhasil tambah Jenjang Jabatan');
    }

    public function edit(JenjangJabatan $jenjang_jabatan)
    {
        return view('kepegawaian.master-data.jenjang-jabatan.edit', ['jenjangJabatan' => $jenjang_jabatan]);
    }

    public function update(Request $request, JenjangJabatan $jenjang_jabatan)
    {
        $request->validate(['kode' => 'required|string|max:10', 'label' => 'required|string|max:160']);
        $jenjang_jabatan->update($request->only('kode', 'label'));
        return redirect()->route('jenjang-jabatan.index')->with('success', 'Berhasil ubah Jenjang Jabatan');
    }

    public function destroy(JenjangJabatan $jenjang_jabatan)
    {
        $jenjang_jabatan->delete();
        return redirect()->route('jenjang-jabatan.index')->with('success', 'Berhasil hapus Jenjang Jabatan');
    }
}


