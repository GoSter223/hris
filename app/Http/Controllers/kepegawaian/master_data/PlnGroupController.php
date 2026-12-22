<?php

namespace App\Http\Controllers\kepegawaian\master_data;

use App\Http\Controllers\Controller;
use App\Models\kepegawaian\master_data\PlnGroup;
use Illuminate\Http\Request;

class PlnGroupController extends Controller
{
    private $plnGroup;

    public function __construct(PlnGroup $plnGroup)
    {
        $this->plnGroup = $plnGroup;
    }

    public function index()
    {
        return view('kepegawaian.master-data.pln-group.index', ['data' => $this->plnGroup->getAllData()]);
    }

    public function create()
    {
        return view('kepegawaian.master-data.pln-group.create');
    }

    public function store(Request $request)
    {
        $request->validate(['kode' => 'required|string|max:10', 'label' => 'required|string|max:60']);
        $this->plnGroup->create($request->only('kode', 'label'));
        return redirect()->route('pln-group.index')->with('success', 'Berhasil tambah PLN Group');
    }

    public function edit(PlnGroup $pln_group)
    {
        return view('kepegawaian.master-data.pln-group.edit', ['plnGroup' => $pln_group]);
    }

    public function update(Request $request, PlnGroup $pln_group)
    {
        $request->validate(['kode' => 'required|string|max:10', 'label' => 'required|string|max:60']);
        $pln_group->update($request->only('kode', 'label'));
        return redirect()->route('pln-group.index')->with('success', 'Berhasil ubah PLN Group');
    }

    public function destroy(PlnGroup $pln_group)
    {
        $pln_group->delete();
        return redirect()->route('pln-group.index')->with('success', 'Berhasil hapus PLN Group');
    }
}



