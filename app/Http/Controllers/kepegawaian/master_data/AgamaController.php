<?php

namespace App\Http\Controllers\kepegawaian\master_data;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAgamaRequest;
use App\Http\Requests\UpdateAgamaRequest;
use App\Models\kepegawaian\master_data\Agama;

class AgamaController extends Controller
{
    private $agama;

    public function __construct(Agama $agama)
    {
        $this->agama = $agama;
    }

    public function index()
    {
        return view('kepegawaian.master-data.agama.index', ['data' => $this->agama->getAllData()]);
    }

    public function create()
    {
        return view('kepegawaian.master-data.agama.create');
    }

    public function store(StoreAgamaRequest $request)
    {
        try {
            $this->agama->create($request->validated());
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal tambah Agama');
        }
        return redirect()->route('agama.index')->with('success', 'Berhasil tambah Agama');
    }

    public function edit(Agama $agama)
    {
        return view('kepegawaian.master-data.agama.edit', ['agama' => $agama]);
    }

    public function update(UpdateAgamaRequest $request, Agama $agama)
    {
        try {
            $agama->update($request->validated());
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal ubah Agama');
        }
        return redirect()->route('agama.index')->with('success', 'Berhasil ubah Agama');
    }

    public function destroy(Agama $agama)
    {
        $agama->delete();
        return redirect()->route('agama.index')->with('success', 'Berhasil hapus Agama');
    }
}



