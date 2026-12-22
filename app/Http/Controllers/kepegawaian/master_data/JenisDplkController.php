<?php

namespace App\Http\Controllers\kepegawaian\master_data;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreJenisDplkRequest;
use App\Http\Requests\UpdateJenisDplkRequest;
use App\Models\kepegawaian\master_data\JenisDplk;

class JenisDplkController extends Controller
{
    private $jenisDplk;

    public function __construct(JenisDplk $jenisDplk)
    {
        $this->jenisDplk = $jenisDplk;
    }

    public function index()
    {
        return view('kepegawaian.master-data.jenis-dplk.index', ['data' => $this->jenisDplk->getAllData()]);
    }

    public function create()
    {
        return view('kepegawaian.master-data.jenis-dplk.create');
    }

    public function store(StoreJenisDplkRequest $request)
    {
        try {
            $this->jenisDplk->create($request->validated());
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal tambah Jenis DPLK');
        }
        return redirect()->route('jenis-dplk.index')->with('success', 'Berhasil tambah Jenis DPLK');
    }

    public function edit(JenisDplk $jenis_dplk)
    {
        return view('kepegawaian.master-data.jenis-dplk.edit', ['jenisDplk' => $jenis_dplk]);
    }

    public function update(UpdateJenisDplkRequest $request, JenisDplk $jenis_dplk)
    {
        try {
            $jenis_dplk->update($request->validated());
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal ubah Jenis DPLK');
        }
        return redirect()->route('jenis-dplk.index')->with('success', 'Berhasil ubah Jenis DPLK');
    }

    public function destroy(JenisDplk $jenis_dplk)
    {
        $jenis_dplk->delete();
        return redirect()->route('jenis-dplk.index')->with('success', 'Berhasil hapus Jenis DPLK');
    }
}



