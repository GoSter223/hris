<?php

namespace App\Http\Controllers;

use App\Models\Natura;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\NaturaTemplateExport;
use App\Imports\NaturaImport;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class NaturaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            $user = Auth::user();
            if (!$user) {
                return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
            }

            if ($user->role === 'operator' || Auth::user()->role === 'administrator') {
                return $next($request);
            }

            return redirect('/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        });
    }

    /**
     * Menampilkan daftar data Natura dengan fitur pencarian dan filter.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Natura::query();

        if ($request->filled('tahun')) {
            $query->where('tahun_realisasi', $request->input('tahun'));
        }

        if ($request->filled('bulan')) {
            $query->where('bulan_realisasi', $request->input('bulan'));
        }

        if ($request->filled('search')) {
            $searchTerm = $request->input('search');
            $query->where('nama_pegawai', 'like', '%' . $searchTerm . '%')
                ->orWhere('nip', 'like', '%' . $searchTerm . '%');
        }

        $naturaData = $query->orderBy('tahun_realisasi', 'desc')
            ->orderBy('bulan_realisasi', 'desc')
            ->orderBy('nama_pegawai')
            ->paginate(10);

        $years = Natura::selectRaw('DISTINCT tahun_realisasi as year')
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();

        $months = [
            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember'
        ];

        return view('natura.index', compact('naturaData', 'years', 'months'));
    }

    /**
     * Menampilkan formulir untuk membuat data Natura baru.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $months = [
            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember'
        ];
        return view('natura.create', compact('months'));
    }

    /**
     * Menyimpan data Natura baru ke database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'tahun_realisasi' => 'required|numeric|digits:4',
            'bulan_realisasi' => 'required|string|size:2',
            'nip' => 'required|string|max:255',
            'nama_pegawai' => 'required|string|max:255',
            'jabatan' => 'nullable|string|max:255',
            'cop_kendaraan' => 'nullable|numeric',
            'fasilitas_hp' => 'nullable|numeric',
            'reimburse_kesehatan' => 'nullable|numeric',
            'asuransi_kesehatan' => 'nullable|numeric',
            'sarana_kerja' => 'nullable|numeric',
            'sppd_manual' => 'nullable|numeric',
            'asuransi_purna_jabatan' => 'nullable|numeric',
            'medical_check_up' => 'nullable|numeric',
            'non_rutin_penyesuaian' => 'nullable|numeric',
        ]);

        try {
            Natura::create($request->all());
            return redirect()->route('natura.index')->with('success', 'Data Natura berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambahkan data: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Menampilkan detail spesifik dari Natura.
     *
     * @param  \App\Models\Natura  $natura
     * @return \Illuminate->Http->Response
     */
    public function show(Natura $natura)
    {
        $months = [
            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember'
        ];
        return view('natura.show', compact('natura', 'months'));
    }

    /**
     * Menampilkan formulir untuk mengedit data Natura yang sudah ada.
     *
     * @param  \App\Models\Natura  $natura
     * @return \Illuminate->Http->Response
     */
    public function edit(Natura $natura)
    {
        $months = [
            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember'
        ];
        return view('natura.edit', compact('natura', 'months'));
    }

    /**
     * Memperbarui data Natura yang sudah ada di database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Natura  $natura
     * @return \Illuminate->Http->Response
     */
    public function update(Request $request, Natura $natura)
    {
        $request->validate([
            'tahun_realisasi' => 'required|numeric|digits:4',
            'bulan_realisasi' => 'required|string|size:2',
            'nip' => 'required|string|max:255',
            'nama_pegawai' => 'required|string|max:255',
            'jabatan' => 'nullable|string|max:255',
            'cop_kendaraan' => 'nullable|numeric',
            'fasilitas_hp' => 'nullable|numeric',
            'reimburse_kesehatan' => 'nullable|numeric',
            'asuransi_kesehatan' => 'nullable|numeric',
            'sarana_kerja' => 'nullable|numeric',
            'sppd_manual' => 'nullable|numeric',
            'asuransi_purna_jabatan' => 'nullable|numeric',
            'medical_check_up' => 'nullable|numeric',
            'non_rutin_penyesuaian' => 'nullable|numeric',
        ]);

        try {
            $natura->update($request->all());
            return redirect()->route('natura.index')->with('success', 'Data Natura berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui data: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Menghapus data dari database.
     *
     * @param  \App\Models\Natura  $natura
     * @return \Illuminate->Http->Response
     */
    public function destroy(Natura $natura)
    {
        try {
            $natura->delete();
            return redirect()->route('natura.index')->with('success', 'Data Natura berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    /**
     * Mengunduh template Excel untuk Natura.
     *
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function downloadTemplate()
    {
        $fileName = 'template_natura.xlsx';
        Excel::store(new NaturaTemplateExport(), $fileName);
        $filePath = Storage::path($fileName);
        return response()->download($filePath)->deleteFileAfterSend(true);
    }

    /**
     * Mengunggah data dari template Excel.
     *
     * @param Request $request
     * @return \Illuminate->Http->Response
     */
    public function uploadTemplate(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls|max:2048',
        ]);

        try {
            Excel::import(new NaturaImport(), $request->file('file'));
            return redirect()->route('natura.index')->with('success', 'Data Natura berhasil diunggah dari Excel.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengunggah data: ' . $e->getMessage());
        }
    }
}
