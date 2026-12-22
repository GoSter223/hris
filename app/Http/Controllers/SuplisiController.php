<?php

namespace App\Http\Controllers;

use App\Models\Suplisi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SuplisiTemplateExport;
use App\Imports\SuplisiImport;
use Illuminate\Support\Facades\Storage;

class SuplisiController extends Controller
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
     * Menampilkan daftar data Suplisi dengan fitur pencarian dan filter.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Suplisi::query();

        if ($request->filled('tahun')) {
            $query->where('bulan', 'like', '%' . $request->input('tahun'));
        }

        if ($request->filled('search')) {
            $searchTerm = $request->input('search');
            $query->where('nama_pegawai', 'like', '%' . $searchTerm . '%')
                ->orWhere('nip', 'like', '%' . $searchTerm . '%');
        }

        $suplisiData = $query->orderBy('bulan', 'desc')->orderBy('nama_pegawai')
            ->paginate(10);

        $years = Suplisi::selectRaw('DISTINCT SUBSTRING(bulan, 4, 4) as year')
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();

        return view('suplisi.index', compact('suplisiData', 'years'));
    }

    /**
     * Menampilkan form tambah data dalam bentuk modal.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('suplisi.create_modal');
    }

    /**
     * Menyimpan data baru ke database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required|string|max:255',
            'nama_pegawai' => 'required|string|max:255',
            'bulan' => [
                'required',
                'string',
                'regex:#^(0[1-9]|1[0-2])-\d{4}$#'
            ],
            'gaji' => 'nullable|numeric',
            'p2_1a' => 'nullable|numeric',
            'p2_1b' => 'nullable|numeric',
            'tunjangan_lokasi' => 'nullable|numeric',
            'tunjangan_perumahan' => 'nullable|numeric',
            'tunjangan_transportasi' => 'nullable|numeric',
            'bantuan_pulsa' => 'nullable|numeric',
            'cuti' => 'nullable|numeric',
            'thr' => 'nullable|numeric',
            'iks' => 'nullable|numeric',
            'ikp' => 'nullable|numeric',
            'winduan' => 'nullable|numeric',
            'honorarium_eo' => 'nullable|numeric',
            'total' => 'nullable|numeric',
        ]);

        Suplisi::create($request->all());

        return redirect()->route('suplisi.index')->with('success', 'Data Suplisi berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail spesifik dari Suplisi.
     *
     * @param  \App\Models\Suplisi  $suplisi
     * @return \Illuminate\Http\Response
     */
    public function show(Suplisi $suplisi)
    {
        return redirect()->route('suplisi.index')->with('info', 'Tidak ada tampilan detail khusus untuk Suplisi.');
    }

    /**
     * Menampilkan form edit data dalam halaman terpisah.
     *
     * @param  \App\Models\Suplisi  $suplisi
     * @return \Illuminate\Http\Response
     */
    public function edit(Suplisi $suplisi)
    {
        return view('suplisi.edit', compact('suplisi'));
    }

    /**
     * Memperbarui data di database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Suplisi  $suplisi
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Suplisi $suplisi)
    {
        $request->validate([
            'nip' => 'required|string|max:255',
            'nama_pegawai' => 'required|string|max:255',
            'bulan' => [
                'required',
                'string',
                'regex:#^(0[1-9]|1[0-2])-\d{4}$#'
            ],
            'gaji' => 'nullable|numeric',
            'p2_1a' => 'nullable|numeric',
            'p2_1b' => 'nullable|numeric',
            'tunjangan_lokasi' => 'nullable|numeric',
            'tunjangan_perumahan' => 'nullable|numeric',
            'tunjangan_transportasi' => 'nullable|numeric',
            'bantuan_pulsa' => 'nullable|numeric',
            'cuti' => 'nullable|numeric',
            'thr' => 'nullable|numeric',
            'iks' => 'nullable|numeric',
            'ikp' => 'nullable|numeric',
            'winduan' => 'nullable|numeric',
            'honorarium_eo' => 'nullable|numeric',
            'total' => 'nullable|numeric',
        ]);

        $suplisi->update($request->all());

        return redirect()->route('suplisi.index')->with('success', 'Data Suplisi berhasil diperbarui.');
    }

    /**
     * Menghapus data dari database.
     *
     * @param  \App\Models\Suplisi  $suplisi
     * @return \Illuminate\Http\Response
     */
    public function destroy(Suplisi $suplisi)
    {
        $suplisi->delete();
        return redirect()->route('suplisi.index')->with('success', 'Data Suplisi berhasil dihapus.');
    }

    /**
     * Mengunduh template Excel untuk Suplisi.
     *
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function downloadTemplate()
    {
        $fileName = 'template_suplisi.xlsx';
        Excel::store(new SuplisiTemplateExport(), $fileName);

        $filePath = Storage::path($fileName);
        return response()->download($filePath)->deleteFileAfterSend(true);
    }

    /**
     * Mengunggah data dari template Excel.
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
            Excel::import(new SuplisiImport(), $request->file('file'));
            return redirect()->route('suplisi.index')->with('success', 'Data Suplisi berhasil diunggah dari Excel.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengunggah data: ' . $e->getMessage());
        }
    }
}
