<?php

namespace App\Http\Controllers\kepegawaian;

use App\Http\Controllers\Controller;
use App\Models\kepegawaian\PosManagement;
use App\Models\kepegawaian\master_data\PosisiKunci;
use Illuminate\Http\Request;

class PosManagementController extends Controller
{
    public function index()
    {
        $posisiKunciMap = PosisiKunci::pluck('label', 'id');
        $data = PosManagement::orderByDesc('id')->get()->map(function (PosManagement $p) use ($posisiKunciMap) {
            return (object) [
                'id' => $p->id,
                'kode_posisi' => $p->kode_posisi,
                'nama_posisi' => $p->nama_posisi,
                'status' => $p->status,
                'start_date' => $p->start_date,
                'end_date' => $p->end_date,
                'nip' => $p->nip,
                'job_key' => $p->job_key,
                'job_level' => $p->job_level,
                'ftk' => $p->ftk,
                'posisi_kunci' => $posisiKunciMap[$p->posisi_kunci_id] ?? '',
                'kode_posisi_atasan_langsung' => $p->kode_posisi_atasan_langsung,
                'nama_posisi_atasan_langsung' => $p->nama_posisi_atasan_langsung,
            ];
        });
        return view('kepegawaian.pos-management.index', compact('data'));
    }

    public function create()
    {
        $posisiKunci = PosisiKunci::orderBy('label')->get(['id','kode','label']);
        return view('kepegawaian.pos-management.create', compact('posisiKunci'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_posisi' => 'required|string|max:100',
            'nama_posisi' => 'required|string|max:255',
            'status' => 'required|string|max:20',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
        ]);

        PosManagement::create([
            'kode_posisi' => $validated['kode_posisi'],
            'nama_posisi' => $validated['nama_posisi'],
            'status' => $validated['status'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'nip' => $request->input('nip'),
            'job_key' => $request->input('job_key'),
            'job_level' => $request->input('job_level'),
            'ftk' => $request->input('ftk'),
            'posisi_kunci_id' => $request->input('posisi_kunci_id'),
            'kode_posisi_atasan_langsung' => $request->input('kode_posisi_atasan_langsung'),
            'nama_posisi_atasan_langsung' => $request->input('nama_posisi_atasan_langsung'),
        ]);

        return redirect()->route('pos-management.index')->with('success', 'POS Management berhasil ditambahkan');
    }

    public function edit(PosManagement $pos_management)
    {
        $posisiKunci = PosisiKunci::orderBy('label')->get(['id','kode','label']);
        return view('kepegawaian.pos-management.edit', ['r' => $pos_management, 'posisiKunci' => $posisiKunci]);
    }

    public function update(Request $request, PosManagement $pos_management)
    {
        $validated = $request->validate([
            'kode_posisi' => 'required|string|max:100',
            'nama_posisi' => 'required|string|max:255',
            'status' => 'required|string|max:20',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
        ]);

        $pos_management->update([
            'kode_posisi' => $validated['kode_posisi'],
            'nama_posisi' => $validated['nama_posisi'],
            'status' => $validated['status'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'nip' => $request->input('nip'),
            'job_key' => $request->input('job_key'),
            'job_level' => $request->input('job_level'),
            'ftk' => $request->input('ftk'),
            'posisi_kunci_id' => $request->input('posisi_kunci_id'),
            'kode_posisi_atasan_langsung' => $request->input('kode_posisi_atasan_langsung'),
            'nama_posisi_atasan_langsung' => $request->input('nama_posisi_atasan_langsung'),
        ]);

        return redirect()->route('pos-management.index')->with('success', 'POS Management berhasil diubah');
    }

    public function destroy(PosManagement $pos_management)
    {
        $pos_management->delete();
        return redirect()->route('pos-management.index')->with('success', 'POS Management berhasil dihapus');
    }
}


