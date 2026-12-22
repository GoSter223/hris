<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\DataPegawai;
use Illuminate\Http\Request;
use App\Models\DataMutasiPajakPegawai;

class MutasiPajakController extends Controller
{
    public function indexMasuk()
    {
        $data = [
            'mutasiPajak' => DataMutasiPajakPegawai::all(),
        ];

        return view('perpajakan.netto_pph_mutasi_masuk.index', $data);
    }

    public function indexKeluar()
    {
        $data = [
            'mutasiPajak' => DataMutasiPajakPegawai::all(),
        ];

        return view('perpajakan.netto_pph_mutasi_keluar.index', $data);
    }

    public function createMasuk()
    {
        $data = [
            'pegawai' => DataPegawai::all(),
            'year' => date('Y'),
        ];

        return view('perpajakan.netto_pph_mutasi_masuk.create', $data);
    }

    public function storeMasuk(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'pegawai_id' => 'required|exists:data_pegawai_organikplnt,id',
            'periode_awal' => 'required|date',
            'periode_akhir' => 'required|date|after_or_equal:periode_awal',
            'pendapatan_netto' => 'required|numeric|min:0',
            'pph21_terbayar' => 'required|numeric|min:0',
        ], [
            'pegawai_id.required' => 'Pegawai harus diisi.',
            'periode_awal.required' => 'Periode awal harus diisi.',
            'periode_akhir.required' => 'Periode akhir harus diisi.',
            'pendapatan_netto.required' => 'Pendapatan netto harus diisi.',
            'pph21_terbayar.required' => 'PPh 21 terbayar harus diisi.',
            'periode_akhir.after_or_equal' => 'Periode akhir harus sama dengan atau setelah periode awal.',
            'data_pegawai_organikplnt_id.required' => 'Data pegawai harus diisi.',
            'data_pegawai_organikplnt_id.exists' => 'Data pegawai tidak ditemukan.',
        ]);

        // dd($request->all());
        DataMutasiPajakPegawai::create([
            'data_pegawai_organikplnt_id' => $request->pegawai_id,
            'tipe_mutasi' => 'Masuk',
            'tahun' => date('Y'),
            'periode_awal' => $request->periode_awal,
            'periode_akhir' => $request->periode_akhir,
            'pendapatan_netto' => $request->pendapatan_netto,
            'pph21_terbayar' => $request->pph21_terbayar,
        ]);

        return redirect()->route('nettoPphMutasiMasuk')->with('success', 'Data mutasi pajak pegawai berhasil ditambahkan.');
    }

    public function editMasuk(DataMutasiPajakPegawai $mutasiPajak)
    {
        $data = [
            'mutasiPajak' => $mutasiPajak,
            'pegawai' => DataPegawai::all(),
            'year' => date('Y'),
        ];

        // dd($mutasiPajak);

        return view('perpajakan.netto_pph_mutasi_masuk.edit', $data);
    }

    public function updateMasuk(Request $request, DataMutasiPajakPegawai $mutasiPajak)
    {
        $request->validate([
            'pegawai_id' => 'required|exists:data_pegawai_organikplnt,id',
            'periode_awal' => 'required|date',
            'periode_akhir' => 'required|date|after_or_equal:periode_awal',
            'pendapatan_netto' => 'required|numeric|min:0',
            'pph21_terbayar' => 'required|numeric|min:0',
        ], [
            'pegawai_id.required' => 'Pegawai harus diisi.',
            'periode_awal.required' => 'Periode awal harus diisi.',
            'periode_akhir.required' => 'Periode akhir harus diisi.',
            'pendapatan_netto.required' => 'Pendapatan netto harus diisi.',
            'pph21_terbayar.required' => 'PPh 21 terbayar harus diisi.',
            'periode_akhir.after_or_equal' => 'Periode akhir harus sama dengan atau setelah periode awal.',
            'data_pegawai_organikplnt_id.required' => 'Data pegawai harus diisi.',
            'data_pegawai_organikplnt_id.exists' => 'Data pegawai tidak ditemukan.',
        ]);

        $mutasiPajak->update([
            'data_pegawai_organikplnt_id' => $request->pegawai_id,
            'periode_awal' => $request->periode_awal,
            'periode_akhir' => $request->periode_akhir,
            'pendapatan_netto' => $request->pendapatan_netto,
            'pph21_terbayar' => $request->pph21_terbayar,
        ]);

        return redirect()->route('nettoPphMutasiMasuk')->with('success', 'Data mutasi pajak pegawai berhasil diperbarui.');
    }

    public function destroyMasuk(DataMutasiPajakPegawai $mutasiPajak)
    {
        $mutasiPajak->delete();

        return redirect()->route('nettoPphMutasiMasuk')->with('success', 'Data mutasi pajak pegawai berhasil dihapus.');
    }
}
