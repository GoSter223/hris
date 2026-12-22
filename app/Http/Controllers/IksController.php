<?php

namespace App\Http\Controllers;

use App\Models\Iks;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\IksTemplateExport;
use App\Imports\IksImport;
use Illuminate\Support\Facades\Storage;

class IksController extends Controller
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
     * Menampilkan daftar data IKS dengan fitur pencarian dan filter.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate->Http->Response
     */
    public function index(Request $request)
    {
        $query = Iks::query();

        if ($request->filled('tahun_realisasi')) {
            $query->where('blth', 'like', '%' . $request->input('tahun_realisasi'));
        }

        if ($request->filled('semester') && $request->input('semester') !== '') {
            $query->where('periode', $request->input('semester'));
        }

        if ($request->filled('search')) {
            $searchTerm = $request->input('search');
            $query->where('nama_pegawai', 'like', '%' . $searchTerm . '%')
                ->orWhere('nip', 'like', '%' . $searchTerm . '%');
        }

        $iksData = $query->orderBy('blth', 'desc')->orderBy('periode')
            ->orderBy('nama_pegawai')
            ->paginate(10);

        $years = Iks::selectRaw('DISTINCT SUBSTRING(blth, 4, 4) as year')
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();

        $semesters = [
            'Semester 1',
            'Semester 2',
        ];

        return view('iks.index', compact('iksData', 'years', 'semesters'));
    }

    /**
     * Redirect, karena tidak ada form create langsung untuk IKS.
     */
    public function create()
    {
        return redirect()->route('iks.index')->with('info', 'Penambahan data IKS hanya melalui upload template.');
    }

    /**
     * Redirect, karena tidak ada store langsung untuk IKS.
     */
    public function store(Request $request)
    {
        return redirect()->route('iks.index')->with('info', 'Penambahan data IKS hanya melalui upload template.');
    }

    /**
     * Menampilkan detail spesifik dari IKS.
     *
     * @param  \App\Models\Iks  $iks
     * @return \Illuminate->Http->Response
     */
    public function show(Iks $iks)
    {
        return redirect()->route('iks.index')->with('info', 'Tidak ada tampilan detail khusus untuk IKS.');
    }

    /**
     * Redirect, karena tidak ada form edit langsung untuk IKS.
     */
    public function edit(Iks $iks)
    {
        return redirect()->route('iks.index')->with('info', 'Pengeditan data IKS hanya melalui upload template (dengan upsert) atau penghapusan lalu upload ulang.');
    }

    /**
     * Redirect, karena tidak ada update langsung untuk IKS.
     */
    public function update(Request $request, Iks $iks)
    {
        return redirect()->route('iks.index')->with('info', 'Pengeditan data IKS hanya melalui upload template (dengan upsert) atau penghapusan lalu upload ulang.');
    }

    /**
     * Menghapus data dari database.
     *
     * @param  \App\Models\Iks  $iks
     * @return \Illuminate->Http->Response
     */
    public function destroy(Iks $iks)
    {
        $iks->delete();
        return redirect()->route('iks.index')->with('success', 'Data IKS berhasil dihapus.');
    }

    /**
     * Mengunduh template Excel untuk IKS.
     *
     * @return \Symfony->Component->HttpFoundation->BinaryFileResponse
     */
    public function downloadTemplate()
    {
        $fileName = 'template_iks.xlsx';
        Excel::store(new IksTemplateExport(), $fileName);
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
            Excel::import(new IksImport(), $request->file('file'));
            return redirect()->route('iks.index')->with('success', 'Data IKS berhasil diunggah dari Excel.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengunggah data: ' . $e->getMessage());
        }
    }
}
