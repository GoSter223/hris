<?php

namespace App\Http\Controllers\kepegawaian\master_data;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStatusKewarganegaraanRequest;
use App\Http\Requests\UpdateStatusKewarganegaraanRequest;
use App\Models\kepegawaian\master_data\StatusKewarganegaraan;

class StatusKewarganegaraanController extends Controller
{
    private $statusKewarganegaraan;

    public function __construct(StatusKewarganegaraan $statusKewarganegaraan)
    {
        $this->statusKewarganegaraan = $statusKewarganegaraan;
    }

    public function index()
    {
        return view('kepegawaian.master-data.status-kewarganegaraan.index', ['data' => $this->statusKewarganegaraan->getAllData()]);
    }

    public function create()
    {
        return view('kepegawaian.master-data.status-kewarganegaraan.create');
    }

    public function store(StoreStatusKewarganegaraanRequest $request)
    {
        try {
            $this->statusKewarganegaraan->create($request->validated());
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal tambah Status Kewarganegaraan');
        }
        return redirect()->route('status-kewarganegaraan.index')->with('success', 'Berhasil tambah Status Kewarganegaraan');
    }

    public function edit(StatusKewarganegaraan $status_kewarganegaraan)
    {
        return view('kepegawaian.master-data.status-kewarganegaraan.edit', ['statusKewarganegaraan' => $status_kewarganegaraan]);
    }

    public function update(UpdateStatusKewarganegaraanRequest $request, StatusKewarganegaraan $status_kewarganegaraan)
    {
        try {
            $status_kewarganegaraan->update($request->validated());
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal ubah Status Kewarganegaraan');
        }
        return redirect()->route('status-kewarganegaraan.index')->with('success', 'Berhasil ubah Status Kewarganegaraan');
    }

    public function destroy(StatusKewarganegaraan $status_kewarganegaraan)
    {
        $status_kewarganegaraan->delete();
        return redirect()->route('status-kewarganegaraan.index')->with('success', 'Berhasil hapus Status Kewarganegaraan');
    }
}



