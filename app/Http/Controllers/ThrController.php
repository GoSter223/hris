<?php

namespace App\Http\Controllers;

use App\Models\Thr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ThrTemplateExport;
use App\Imports\ThrImport;
use Illuminate\Support\Facades\Storage;

class ThrController extends Controller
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
     * Menampilkan daftar data THR dengan fitur pencarian dan filter.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate->Http->Response
     */
    public function index(Request $request)
    {
        $query = Thr::query();

        if ($request->filled('tahun')) {
            $query->where('blth', 'like', '%' . $request->input('tahun'));
        }

        if ($request->filled('jenis_thr') && $request->input('jenis_thr') !== '') {
            $query->where('jenis_thr', $request->input('jenis_thr'));
        }

        if ($request->filled('search')) {
            $searchTerm = $request->input('search');
            $query->where('nama_pegawai', 'like', '%' . $searchTerm . '%')
                ->orWhere('nip', 'like', '%' . $searchTerm . '%');
        }

        $thrData = $query->orderBy('blth', 'desc')->orderBy('nama_pegawai')
            ->paginate(10);

        $years = Thr::selectRaw('DISTINCT SUBSTRING(blth, 4, 4) as year')
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();

        $thrTypes = [
            1 => 'THR IDUL FITRI',
            2 => 'NATAL',
            3 => 'NYEPI',
            4 => 'WAISAK',
        ];

        return view('thr.index', compact('thrData', 'years', 'thrTypes'));
    }

    /**
     * Redirect, karena tidak ada form create langsung untuk THR.
     */
    public function create()
    {
        return redirect()->route('thr.index')->with('info', 'Penambahan data THR hanya melalui upload template.');
    }

    /**
     * Redirect, karena tidak ada store langsung untuk THR.
     */
    public function store(Request $request)
    {
        return redirect()->route('thr.index')->with('info', 'Penambahan data THR hanya melalui upload template.');
    }

    /**
     * Menampilkan detail spesifik dari THR.
     *
     * @param  \App->Models->Thr  $thr
     * @return \Illuminate->Http->Response
     */
    public function show(Thr $thr)
    {
        return redirect()->route('thr.index')->with('info', 'Tidak ada tampilan detail khusus untuk THR.');
    }

    /**
     * Redirect, karena tidak ada form edit langsung untuk THR.
     */
    public function edit(Thr $thr)
    {
        return redirect()->route('thr.index')->with('info', 'Pengeditan data THR hanya melalui upload template (dengan upsert) atau penghapusan lalu upload ulang.');
    }

    /**
     * Redirect, karena tidak ada update langsung untuk THR.
     */
    public function update(Request $request, Thr $thr)
    {
        return redirect()->route('thr.index')->with('info', 'Pengeditan data THR hanya melalui upload template (dengan upsert) atau penghapusan lalu upload ulang.');
    }

    /**
     * Menghapus data dari database.
     *
     * @param  \App->Models->Thr  $thr
     * @return \Illuminate->Http->Response
     */
    public function destroy(Thr $thr)
    {
        $thr->delete();
        return redirect()->route('thr.index')->with('success', 'Data THR berhasil dihapus.');
    }

    /**
     * Mengunduh template Excel untuk THR.
     *
     * @return \Symfony->Component->HttpFoundation->BinaryFileResponse
     */
    public function downloadTemplate()
    {
        $fileName = 'template_thr.xlsx';
        Excel::store(new ThrTemplateExport(), $fileName);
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
            Excel::import(new ThrImport(), $request->file('file'));
            return redirect()->route('thr.index')->with('success', 'Data THR berhasil diunggah dari Excel.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengunggah data: ' . $e->getMessage());
        }
    }
}
