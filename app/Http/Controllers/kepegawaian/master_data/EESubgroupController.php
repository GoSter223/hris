<?php

namespace App\Http\Controllers\kepegawaian\master_data;

use App\Http\Controllers\Controller;
use App\Models\kepegawaian\master_data\EESubgroup;
use App\Models\kepegawaian\master_data\EEGroup;
use Illuminate\Http\Request;

class EESubgroupController extends Controller
{
    private $eeSubgroup;

    public function __construct(EESubgroup $eeSubgroup)
    {
        $this->eeSubgroup = $eeSubgroup;
    }

    public function index()
    {
        return view('kepegawaian.master-data.ee-subgroup.index', ['data' => $this->eeSubgroup->getAllData()]);
    }

    public function create()
    {
        $eeGroups = EEGroup::orderBy('kode_ee_group')->get(['kode_ee_group', 'ee_group']);
        return view('kepegawaian.master-data.ee-subgroup.create', compact('eeGroups'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_ee_subgroup' => ['required', 'string', 'max:300'],
            'ee_subgroup' => ['required', 'string', 'max:200'],
            'keterangan' => ['nullable', 'string', 'max:200'],
            'kode_ee_group' => ['required', 'string', 'max:30'],
            'ee_group' => ['required', 'string', 'max:200'],
        ]);
        $this->eeSubgroup->create($request->only('kode_ee_subgroup', 'ee_subgroup', 'keterangan', 'kode_ee_group', 'ee_group'));
        return redirect()->route('ee-subgroup.index')->with('success', 'Berhasil tambah EE Subgroup');
    }

    public function edit(EESubgroup $ee_subgroup)
    {
        $eeGroups = EEGroup::orderBy('kode_ee_group')->get(['kode_ee_group', 'ee_group']);
        return view('kepegawaian.master-data.ee-subgroup.edit', ['eeSubgroup' => $ee_subgroup, 'eeGroups' => $eeGroups]);
    }

    public function update(Request $request, EESubgroup $ee_subgroup)
    {
        $request->validate([
            'kode_ee_subgroup' => ['required', 'string', 'max:300'],
            'ee_subgroup' => ['required', 'string', 'max:200'],
            'keterangan' => ['nullable', 'string', 'max:200'],
            'kode_ee_group' => ['required', 'string', 'max:30'],
            'ee_group' => ['required', 'string', 'max:200'],
        ]);
        $ee_subgroup->update($request->only('kode_ee_subgroup', 'ee_subgroup', 'keterangan', 'kode_ee_group', 'ee_group'));
        return redirect()->route('ee-subgroup.index')->with('success', 'Berhasil ubah EE Subgroup');
    }

    public function destroy(EESubgroup $ee_subgroup)
    {
        $ee_subgroup->delete();
        return redirect()->route('ee-subgroup.index')->with('success', 'Berhasil hapus EE Subgroup');
    }
}


