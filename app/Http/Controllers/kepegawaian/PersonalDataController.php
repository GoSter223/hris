<?php

namespace App\Http\Controllers\kepegawaian;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

// Models yang sudah ada
use App\Models\MAgama;
use App\Models\MJenisKelamin;
use App\Models\MStatusNikah;
use App\Models\MStatusKewarganegaraan;
use App\Models\DataPegawai;

// [DIPERBAIKI] - Import model dari namespace yang benar
// Sesuaikan path ini jika berbeda di proyek Anda
use App\Models\kepegawaian\master_data\Title;
use App\Models\kepegawaian\master_data\GelarDepan;
use App\Models\kepegawaian\master_data\GelarBelakang;
use App\Models\kepegawaian\master_data\Suku;

class PersonalDataController extends Controller
{
    public function index()
    {
        // Menggunakan model DataPegawai dengan field yang sesuai dengan tabel data_pegawai_hris
        $data = DataPegawai::orderByDesc('id')->get();

        return view('kepegawaian.personal-data.index', compact('data'));
    }

    public function create()
    {
        // Data master yang sudah ada
        $agamas = MAgama::orderBy('label')->get();
        $jenisKelamins = MJenisKelamin::orderBy('label')->get();
        $statusNikahs = MStatusNikah::orderBy('label')->get();
        $kewarganegaraans = MStatusKewarganegaraan::orderBy('label')->get();

        // [DIPERBAIKI] - Ambil data menggunakan nama Model yang benar
        $titles = Title::orderBy('label')->get();
        $gelarDepans = GelarDepan::orderBy('label')->get();
        $gelarBelakangs = GelarBelakang::orderBy('label')->get();
        $sukus = Suku::orderBy('label')->get();

        // Kirim semua data ke view
        return view('kepegawaian.personal-data.create', compact(
            'agamas',
            'jenisKelamins',
            'statusNikahs',
            'kewarganegaraans',
            'titles',
            'gelarDepans',
            'gelarBelakangs',
            'sukus'
        ));
    }

    public function store(Request $request)
    {
        // Logika untuk menyimpan data (tidak diubah)
        $validated = $request->validate([
            'nip' => 'required|string|max:50',
            // ... validasi lainnya ...
            'nama_lengkap' => 'required|string|max:255',
        ]);

        $pegawai = new DataPegawai();
        $pegawai->nama_lengkap = $validated['nama_lengkap'];
        $pegawai->nip = $validated['nip'];
        // ... sisa logika penyimpanan ...
        $pegawai->save();

        return redirect()->route('personal-data.index')->with('success', 'Data pegawai berhasil disimpan');
    }

    public function edit($id)
    {
        // [DIPERBAIKI] - Menggunakan nama Model yang benar
        $pegawai = DataPegawai::findOrFail($id);

        $masters = [
            'titles' => Title::orderBy('label')->get(['id', 'kode', 'label']),
            'gelarDepans' => GelarDepan::orderBy('label')->get(['id', 'kode', 'label']),
            'gelarBelakangs' => GelarBelakang::orderBy('label')->get(['id', 'kode', 'label']),
            // ... sisa data master ...
            'sukus' => Suku::orderBy('label')->get(['id', 'label']),
        ];
        return view('kepegawaian.personal-data.edit', array_merge($masters, ['p' => $pegawai]));
    }

    public function update(Request $request, $id)
    {
        // Logika untuk update data (tidak diubah)
        // ...
        return redirect()->route('personal-data.index')->with('success', 'Data pegawai berhasil diubah');
    }

    public function destroy($id)
    {
        // Logika untuk hapus data (tidak diubah)
        // ...
        return redirect()->route('personal-data.index')->with('success', 'Data pegawai berhasil dihapus');
    }
}

