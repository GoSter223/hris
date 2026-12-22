<?php

namespace App\Http\Controllers\kepegawaian\master_data;

use App\Http\Controllers\Controller;
use App\Models\kepegawaian\master_data\EEGroup;
use Illuminate\Http\Request;

class EEGroupController extends Controller
{
    private $eeGroup;

    public function __construct(EEGroup $eeGroup)
    {
        $this->eeGroup = $eeGroup;
    }

    public function index()
    {
        return view('kepegawaian.master-data.ee-group.index', ['data' => $this->eeGroup->getAllData()]);
    }

    public function create()
    {
        return view('kepegawaian.master-data.ee-group.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_ee_group' => ['required', 'string', 'max:10'],
            'ee_group' => ['required', 'string', 'max:200'],
            'keterangan' => ['nullable', 'string', 'max:200'],
        ]);
        $this->eeGroup->create($request->only('kode_ee_group', 'ee_group', 'keterangan'));
        return redirect()->route('ee-group.index')->with('success', 'Berhasil tambah EE Group');
    }

    public function edit(EEGroup $ee_group)
    {
        return view('kepegawaian.master-data.ee-group.edit', ['eeGroup' => $ee_group]);
    }

    public function update(Request $request, EEGroup $ee_group)
    {
        $request->validate([
            'kode_ee_group' => ['required', 'string', 'max:10'],
            'ee_group' => ['required', 'string', 'max:200'],
            'keterangan' => ['nullable', 'string', 'max:200'],
        ]);
        $ee_group->update($request->only('kode_ee_group', 'ee_group', 'keterangan'));
        return redirect()->route('ee-group.index')->with('success', 'Berhasil ubah EE Group');
    }

    public function destroy(EEGroup $ee_group)
    {
        $ee_group->delete();
        return redirect()->route('ee-group.index')->with('success', 'Berhasil hapus EE Group');
    }
}


