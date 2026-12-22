<?php

namespace App\Http\Controllers;

use App\Models\TunjanganCuti;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TunjanganCutiTemplateExport;
use App\Imports\TunjanganCutiImport;
use Illuminate\Support\Facades\Storage;

class TunjanganCutiController extends Controller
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
     * Menampilkan daftar data Tunjangan Cuti dengan fitur pencarian dan filter.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = TunjanganCuti::query();

        if ($request->filled('tahun')) {
            $query->where('blth', 'like', '%' . $request->input('tahun'));
        }

        if ($request->filled('search')) {
            $searchTerm = $request->input('search');
            $query->where('nama_pegawai', 'like', '%' . $searchTerm . '%')
                ->orWhere('nip', 'like', '%' . $searchTerm . '%');
        }

        $tunjanganCutiData = $query->orderBy('blth', 'desc')->orderBy('nama_pegawai')
            ->paginate(10);

        $years = TunjanganCuti::selectRaw('DISTINCT SUBSTRING(blth, 4, 4) as year')
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();

        return view('tunjangan_cuti.index', compact('tunjanganCutiData', 'years'));
    }

    /**
     * Redirect, karena tidak ada form create langsung untuk Tunjangan Cuti.
     */
    public function create()
    {
        return redirect()->route('tunjangan-cuti.index')->with('info', 'Penambahan data Tunjangan Cuti hanya melalui upload template.');
    }

    /**
     * Redirect, karena tidak ada store langsung untuk Tunjangan Cuti.
     */
    public function store(Request $request)
    {
        return redirect()->route('tunjangan-cuti.index')->with('info', 'Penambahan data Tunjangan Cuti hanya melalui upload template.');
    }

    /**
     * Menampilkan detail spesifik dari Tunjangan Cuti.
     *
     * @param  \App\Models\TunjanganCuti  $tunjanganCuti
     * @return \Illuminate\Http\Response
     */
    public function show(TunjanganCuti $tunjanganCuti)
    {
        return redirect()->route('tunjangan-cuti.index')->with('info', 'Tidak ada tampilan detail khusus untuk Tunjangan Cuti.');
    }

    /**
     * Redirect, karena tidak ada form edit langsung untuk Tunjangan Cuti.
     */
    public function edit(TunjanganCuti $tunjanganCuti)
    {
        return redirect()->route('tunjangan-cuti.index')->with('info', 'Pengeditan data Tunjangan Cuti hanya melalui upload template (dengan upsert) atau penghapusan lalu upload ulang.');
    }

    /**
     * Redirect, karena tidak ada update langsung untuk Tunjangan Cuti.
     */
    public function update(Request $request, TunjanganCuti $tunjanganCuti)
    {
        return redirect()->route('tunjangan-cuti.index')->with('info', 'Pengeditan data Tunjangan Cuti hanya melalui upload template (dengan upsert) atau penghapusan lalu upload ulang.');
    }

    /**
     * Menghapus data dari database.
     *
     * @param  \App\Models\TunjanganCuti  $tunjanganCuti
     * @return \Illuminate\Http\Response
     */
    public function destroy(TunjanganCuti $tunjanganCuti)
    {
        $tunjanganCuti->delete();
        return redirect()->route('tunjangan-cuti.index')->with('success', 'Data Tunjangan Cuti berhasil dihapus.');
    }

    /**
     * Mengunduh template Excel untuk Tunjangan Cuti.
     *
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function downloadTemplate()
    {
        $fileName = 'template_tunjangan_cuti.xlsx';
        Excel::store(new TunjanganCutiTemplateExport(), $fileName);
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
            Excel::import(new TunjanganCutiImport(), $request->file('file'));
            return redirect()->route('tunjangan-cuti.index')->with('success', 'Data Tunjangan Cuti berhasil diunggah dari Excel.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengunggah data: ' . $e->getMessage());
        }
    }
}
