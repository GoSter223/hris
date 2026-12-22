<?php

namespace App\Http\Controllers;

use App\Models\PendMutasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PendMutasiTemplateExport;
use App\Imports\PendMutasiImport;
use Illuminate\Support\Facades\Storage;

class PendMutasiController extends Controller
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
     * Menampilkan daftar data Pend. Mutasi dengan fitur pencarian dan filter.
     * Display a listing of the Pend. Mutasi data with search and filter functionality.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = PendMutasi::query();

        if ($request->filled('tahun')) {
            $query->where('tahun', $request->input('tahun'));
        }

        if ($request->filled('search')) {
            $searchTerm = $request->input('search');
            $query->where('nama_pegawai', 'like', '%' . $searchTerm . '%')
                ->orWhere('nip', 'like', '%' . $searchTerm . '%');
        }

        $pendMutasi = $query->orderBy('tahun', 'desc')
            ->orderBy('bulan_awal', 'desc')
            ->orderBy('nama_pegawai')
            ->paginate(10);

        $years = PendMutasi::select('tahun')->distinct()->orderBy('tahun', 'desc')->pluck('tahun')->toArray();

        return view('pend_mutasi.index', compact('pendMutasi', 'years'));
    }

    /**
     * Menampilkan form tambah data dalam bentuk modal.
     * Show the form for creating a new resource (via modal).
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('pend_mutasi.create_modal');
    }

    /**
     * Menyimpan data baru ke database.
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required|string|max:255',
            'nama_pegawai' => 'required|string|max:255',
            'tahun' => 'required|string|max:4',
            'bulan_awal' => 'required|string|max:7',
            'bulan_akhir' => 'required|string|max:7',
            'pendapatan_netto' => 'nullable|numeric',
            'pph_terpotong' => 'nullable|numeric',
        ]);

        PendMutasi::create($request->all());

        return redirect()->route('pend-mutasi.index')->with('success', 'Data Pend. Mutasi berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail spesifik dari Pend. Mutasi.
     * Display the specified resource.
     *
     * @param  \App\Models\PendMutasi  $pendMutasi
     * @return \Illuminate\Http\Response
     */
    public function show(PendMutasi $pendMutasi)
    {
        return redirect()->route('pend-mutasi.index')->with('info', 'Tidak ada tampilan detail khusus untuk Pendapatan Mutasi.');
    }

    /**
     * Menampilkan form edit data dalam halaman terpisah.
     * Show the form for editing the specified resource (on a separate page).
     *
     * @param  \App\Models\PendMutasi  $pendMutasi
     * @return \Illuminate\Http\Response
     */
    public function edit(PendMutasi $pendMutasi)
    {
        return view('pend_mutasi.edit', compact('pendMutasi'));
    }

    /**
     * Memperbarui data di database.
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\PendMutasi  $pendMutasi
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, PendMutasi $pendMutasi)
    {
        $request->validate([
            'nip' => 'required|string|max:255',
            'nama_pegawai' => 'required|string|max:255',
            'tahun' => 'required|string|max:4',
            'bulan_awal' => 'required|string|max:7',
            'bulan_akhir' => 'required|string|max:7',
            'pendapatan_netto' => 'nullable|numeric',
            'pph_terpotong' => 'nullable|numeric',
        ]);

        $pendMutasi->update($request->all());

        return redirect()->route('pend-mutasi.index')->with('success', 'Data Pend. Mutasi berhasil diperbarui.');
    }

    /**
     * Menghapus data dari database.
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\PendMutasi  $pendMutasi
     * @return \Illuminate\Http\Response
     */
    public function destroy(PendMutasi $pendMutasi)
    {
        $pendMutasi->delete();
        return redirect()->route('pend-mutasi.index')->with('success', 'Data Pend. Mutasi berhasil dihapus.');
    }

    /**
     * Mengunduh template Excel untuk Pend. Mutasi.
     * Downloads the Excel template for Pend. Mutasi.
     *
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function downloadTemplate()
    {
        $fileName = 'template_pend_mutasi.xlsx';
        Excel::store(new PendMutasiTemplateExport(), $fileName);

        $filePath = Storage::path($fileName);
        return response()->download($filePath)->deleteFileAfterSend(true);
    }

    /**
     * Mengunggah data dari template Excel.
     * Uploads data from an Excel template.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function uploadTemplate(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls|max:2048',
        ]);

        try {
            Excel::import(new PendMutasiImport(), $request->file('file'));
            return redirect()->route('pend-mutasi.index')->with('success', 'Data Pend. Mutasi berhasil diunggah dari Excel.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengunggah data: ' . $e->getMessage());
        }
    }
}
