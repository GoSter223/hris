<?php

namespace App\Http\Controllers\kepegawaian\master_data;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNegaraRequest;
use App\Http\Requests\UpdateNegaraRequest;
use App\Models\kepegawaian\master_data\Negara;

class NegaraController extends Controller
{
    private $negara;

    public function __construct(Negara $negara)
    {
        $this->negara = $negara;
    }

    public function index()
    {
        return view('kepegawaian.master-data.negara.index', ['data' => $this->negara->getAllData()]);
    }

    public function create()
    {
        return view('kepegawaian.master-data.negara.create');
    }

    public function store(StoreNegaraRequest $request)
    {
        try {
            $this->negara->create($request->validated());
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal tambah Negara');
        }
        return redirect()->route('negara.index')->with('success', 'Berhasil tambah Negara');
    }

    public function edit(Negara $negara)
    {
        return view('kepegawaian.master-data.negara.edit', ['negara' => $negara]);
    }

    public function update(UpdateNegaraRequest $request, Negara $negara)
    {
        try {
            $negara->update($request->validated());
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal ubah Negara');
        }
        return redirect()->route('negara.index')->with('success', 'Berhasil ubah Negara');
    }

    public function destroy(Negara $negara)
    {
        $negara->delete();
        return redirect()->route('negara.index')->with('success', 'Berhasil hapus Negara');
    }
}


