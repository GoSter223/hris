<?php

namespace App\Http\Controllers;

use App\Models\BiayaSppd;
use App\Models\LevelSppd;
use Illuminate\Http\Request;

class BiayaSppdController extends Controller
{
    public function index()
    {
        $data = [
            'biayaSppd' => BiayaSppd::all()
        ];
        return view('sppd.biaya_sppd.index', $data);
    }

    public function create()
    {
        $data = [
            'levelSppd' => LevelSppd::all()
        ];
        return view('sppd.biaya_sppd.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'periode_awal' => 'required|date',
            'periode_akhir' => 'required|date|after_or_equal:periode_awal',
            'level_sppd_id' => 'required|exists:level_sppd,id',
            'konsumsi' => 'required|numeric|min:0',
            'loundry' => 'required|numeric|min:0',
            'transportasi_lokal' => 'required|numeric|min:0',
            'penginapan' => 'required|numeric|min:0',
            'lumpsum_penginapan' => 'required|numeric|min:0',
        ], [
            'periode_awal.required' => 'Periode awal harus diisi.',
            'periode_akhir.required' => 'Periode akhir harus diisi.',
            'level_sppd_id.required' => 'Level SPPD harus dipilih.',
            'konsumsi.required' => 'Konsumsi harus diisi.',
            'loundry.required' => 'Loundry harus diisi.',
            'transportasi_lokal.required' => 'Transportasi lokal harus diisi.',
            'penginapan.required' => 'Penginapan harus diisi.',
            'lumpsum_penginapan.required' => 'Lumpsum penginapan harus diisi.',
            'periode_akhir.after_or_equal' => 'Periode akhir harus sama atau setelah periode awal.',
            'level_sppd_id.exists' => 'Level SPPD yang dipilih tidak valid.'
        ]);

        // dd($request->all());

        BiayaSppd::create($request->all());

        return redirect()->route('biayaSppd')->with('success', 'Data Biaya SPPD berhasil ditambahkan.');
    }

    public function edit(BiayaSppd $biayaSppd)
    {
        $data = [
            'biayaSppd' => $biayaSppd,
            'levelSppd' => LevelSppd::all()
        ];
        return view('sppd.biaya_sppd.edit', $data);
    }

    public function update(Request $request, BiayaSppd $biayaSppd)
    {
        $request->validate([
            'periode_awal' => 'required|date',
            'periode_akhir' => 'required|date|after_or_equal:periode_awal',
            'level_sppd_id' => 'required|exists:level_sppd,id',
            'konsumsi' => 'required|numeric|min:0',
            'loundry' => 'required|numeric|min:0',
            'transportasi_lokal' => 'required|numeric|min:0',
            'penginapan' => 'required|numeric|min:0',
            'lumpsum_penginapan' => 'required|numeric|min:0',
        ], [
            'periode_awal.required' => 'Periode awal harus diisi.',
            'periode_akhir.required' => 'Periode akhir harus diisi.',
            'level_sppd_id.required' => 'Level SPPD harus dipilih.',
            'konsumsi.required' => 'Konsumsi harus diisi.',
            'loundry.required' => 'Loundry harus diisi.',
            'transportasi_lokal.required' => 'Transportasi lokal harus diisi.',
            'penginapan.required' => 'Penginapan harus diisi.',
            'lumpsum_penginapan.required' => 'Lumpsum penginapan harus diisi.',
            'periode_akhir.after_or_equal' => 'Periode akhir harus sama atau setelah periode awal.',
            'level_sppd_id.exists' => 'Level SPPD yang dipilih tidak valid.'
        ]);

        $biayaSppd->update($request->all());

        return redirect()->route('biayaSppd')->with('success', 'Data Biaya SPPD berhasil diperbarui.');
    }

    public function destroy(BiayaSppd $biayaSppd)
    {
        $biayaSppd->delete();
        return redirect()->route('biayaSppd')->with('success', 'Data Biaya SPPD berhasil dihapus.');
    }
}
