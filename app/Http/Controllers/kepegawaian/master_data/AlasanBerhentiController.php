<?php

namespace App\Http\Controllers\kepegawaian\master_data;

use App\Http\Controllers\Controller;
use App\Models\kepegawaian\master_data\AlasanBerhenti;
use Illuminate\Http\Request;

class AlasanBerhentiController extends Controller
{
    private $alasanBerhenti;

    public function __construct(AlasanBerhenti $alasanBerhenti)
    {
        $this->alasanBerhenti = $alasanBerhenti;
    }

    public function index()
    {
        return view('kepegawaian.master-data.alasan-berhenti.index', ['data' => $this->alasanBerhenti->getAllData()]);
    }

    public function create()
    {
        return view('kepegawaian.master-data.alasan-berhenti.create');
    }

    public function store(Request $request)
    {
        $request->validate(['kode' => 'required|string|max:10', 'name' => 'required|string|max:255']);
        $this->alasanBerhenti->create($request->only('kode', 'name'));
        return redirect()->route('alasan-berhenti.index')->with('success', 'Berhasil tambah Alasan Berhenti');
    }

    public function edit(AlasanBerhenti $alasan_berhenti)
    {
        return view('kepegawaian.master-data.alasan-berhenti.edit', ['alasanBerhenti' => $alasan_berhenti]);
    }

    public function update(Request $request, AlasanBerhenti $alasan_berhenti)
    {
        $request->validate(['kode' => 'required|string|max:10', 'name' => 'required|string|max:255']);
        $alasan_berhenti->update($request->only('kode', 'name'));
        return redirect()->route('alasan-berhenti.index')->with('success', 'Berhasil ubah Alasan Berhenti');
    }

    public function destroy(AlasanBerhenti $alasan_berhenti)
    {
        $alasan_berhenti->delete();
        return redirect()->route('alasan-berhenti.index')->with('success', 'Berhasil hapus Alasan Berhenti');
    }
}


