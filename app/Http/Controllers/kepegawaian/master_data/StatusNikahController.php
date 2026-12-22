<?php

namespace App\Http\Controllers\kepegawaian\master_data;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStatusNikahRequest;
use App\Http\Requests\UpdateStatusNikahRequest;
use App\Models\kepegawaian\master_data\StatusNikah;

class StatusNikahController extends Controller
{
    private $statusNikah;

    public function __construct(StatusNikah $statusNikah)
    {
        $this->statusNikah = $statusNikah;
    }

    public function index()
    {
        return view('kepegawaian.master-data.status-nikah.index', ['data' => $this->statusNikah->getAllData()]);
    }

    public function create()
    {
        return view('kepegawaian.master-data.status-nikah.create');
    }

    public function store(StoreStatusNikahRequest $request)
    {
        try {
            $this->statusNikah->create($request->validated());
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal tambah Status Nikah');
        }
        return redirect()->route('status-nikah.index')->with('success', 'Berhasil tambah Status Nikah');
    }

    public function edit(StatusNikah $status_nikah)
    {
        return view('kepegawaian.master-data.status-nikah.edit', ['statusNikah' => $status_nikah]);
    }

    public function update(UpdateStatusNikahRequest $request, StatusNikah $status_nikah)
    {
        try {
            $status_nikah->update($request->validated());
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal ubah Status Nikah');
        }
        return redirect()->route('status-nikah.index')->with('success', 'Berhasil ubah Status Nikah');
    }

    public function destroy(StatusNikah $status_nikah)
    {
        $status_nikah->delete();
        return redirect()->route('status-nikah.index')->with('success', 'Berhasil hapus Status Nikah');
    }
}



