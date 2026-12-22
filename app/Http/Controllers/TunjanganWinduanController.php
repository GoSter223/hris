<?php

namespace App\Http\Controllers;

use App\Models\TunjanganWinduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TunjanganWinduanTemplateExport;
use App\Imports\TunjanganWinduanImport;
use Illuminate\Support\Facades\Storage;

class TunjanganWinduanController extends Controller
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
     * Menampilkan daftar data Tunjangan Winduan dengan fitur pencarian dan filter.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = TunjanganWinduan::query();

        if ($request->filled('tahun')) {
            $query->where('periode', $request->input('tahun'));
        }

        if ($request->filled('search')) {
            $searchTerm = $request->input('search');
            $query->where('nama_pegawai', 'like', '%' . $searchTerm . '%')
                ->orWhere('nip', 'like', '%' . $searchTerm . '%');
        }

        $tunjanganWinduanData = $query->orderBy('blth', 'desc')->orderBy('periode', 'desc')->orderBy('nama_pegawai')
            ->paginate(10);

        $years = TunjanganWinduan::selectRaw('DISTINCT periode as year')
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();

        return view('tunjangan_winduan.index', compact('tunjanganWinduanData', 'years'));
    }

    /**
     * Redirect, karena tidak ada form create langsung untuk Tunjangan Winduan.
     */
    public function create()
    {
        return redirect()->route('tunjangan-winduan.index')->with('info', 'Penambahan data Tunjangan Winduan hanya melalui upload template.');
    }

    /**
     * Redirect, karena tidak ada store langsung untuk Tunjangan Winduan.
     */
    public function store(Request $request)
    {
        return redirect()->route('tunjangan-winduan.index')->with('info', 'Penambahan data Tunjangan Winduan hanya melalui upload template.');
    }

    /**
     * Menampilkan detail spesifik dari Tunjangan Winduan.
     *
     * @param  \App\Models\TunjanganWinduan  $tunjanganWinduan
     * @return \Illuminate\Http\Response
     */
    public function show(TunjanganWinduan $tunjanganWinduan)
    {
        return redirect()->route('tunjangan-winduan.index')->with('info', 'Tidak ada tampilan detail khusus untuk Tunjangan Winduan.');
    }

    /**
     * Redirect, karena tidak ada form edit langsung untuk Tunjangan Winduan.
     */
    public function edit(TunjanganWinduan $tunjanganWinduan)
    {
        return redirect()->route('tunjangan-winduan.index')->with('info', 'Pengeditan data Tunjangan Winduan hanya melalui upload template (dengan upsert) atau penghapusan lalu upload ulang.');
    }

    /**
     * Redirect, karena tidak ada update langsung untuk Tunjangan Winduan.
     */
    public function update(Request $request, TunjanganWinduan $tunjanganWinduan)
    {
        return redirect()->route('tunjangan-winduan.index')->with('info', 'Pengeditan data Tunjangan Winduan hanya melalui upload template (dengan upsert) atau penghapusan lalu upload ulang.');
    }

    /**
     * Menghapus data dari database.
     *
     * @param  \App\Models\TunjanganWinduan  $tunjanganWinduan
     * @return \Illuminate\Http\Response
     */
    public function destroy(TunjanganWinduan $tunjanganWinduan)
    {
        $tunjanganWinduan->delete();
        return redirect()->route('tunjangan-winduan.index')->with('success', 'Data Tunjangan Winduan berhasil dihapus.');
    }

    /**
     * Mengunduh template Excel untuk Tunjangan Winduan.
     *
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function downloadTemplate()
    {
        $fileName = 'template_tunjangan_winduan.xlsx';
        Excel::store(new TunjanganWinduanTemplateExport(), $fileName);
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
            Excel::import(new TunjanganWinduanImport(), $request->file('file'));
            return redirect()->route('tunjangan-winduan.index')->with('success', 'Data Tunjangan Winduan berhasil diunggah dari Excel.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengunggah data: ' . $e->getMessage());
        }
    }
}
