<?php

namespace App\Http\Controllers;

use App\Models\Ikp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\IkpTemplateExport;
use App\Imports\IkpImport;
use Illuminate\Support\Facades\Storage;

class IkpController extends Controller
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
     * Menampilkan daftar data IKP dengan fitur pencarian dan filter.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Ikp::query();

        if ($request->filled('tahun')) {
            $query->where('periode', $request->input('tahun'));
        }

        if ($request->filled('search')) {
            $searchTerm = $request->input('search');
            $query->where('nama_pegawai', 'like', '%' . $searchTerm . '%')
                ->orWhere('nip', 'like', '%' . $searchTerm . '%');
        }

        $ikpData = $query->orderBy('blth', 'desc')->orderBy('periode', 'desc')->orderBy('nama_pegawai')
            ->paginate(10);

        $years = Ikp::selectRaw('DISTINCT periode as year')
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();


        return view('ikp.index', compact('ikpData', 'years'));
    }

    /**
     * Redirect, karena tidak ada form create langsung untuk IKP.
     */
    public function create()
    {
        return redirect()->route('ikp.index')->with('info', 'Penambahan data IKP hanya melalui upload template.');
    }

    /**
     * Redirect, karena tidak ada store langsung untuk IKP.
     */
    public function store(Request $request)
    {
        return redirect()->route('ikp.index')->with('info', 'Penambahan data IKP hanya melalui upload template.');
    }

    /**
     * Menampilkan detail spesifik dari IKP.
     *
     * @param  \App\Models\Ikp  $ikp
     * @return \Illuminate\Http\Response
     */
    public function show(Ikp $ikp)
    {
        return redirect()->route('ikp.index')->with('info', 'Tidak ada tampilan detail khusus untuk IKP.');
    }

    /**
     * Redirect, karena tidak ada form edit langsung untuk IKP.
     */
    public function edit(Ikp $ikp)
    {
        return redirect()->route('ikp.index')->with('info', 'Pengeditan data IKP hanya melalui upload template (dengan upsert) atau penghapusan lalu upload ulang.');
    }

    /**
     * Redirect, karena tidak ada update langsung untuk IKP.
     */
    public function update(Request $request, Ikp $ikp)
    {
        return redirect()->route('ikp.index')->with('info', 'Pengeditan data IKP hanya melalui upload template (dengan upsert) atau penghapusan lalu upload ulang.');
    }

    /**
     * Menghapus data dari database.
     *
     * @param  \App\Models\Ikp  $ikp
     * @return \Illuminate\Http->Response
     */
    public function destroy(Ikp $ikp)
    {
        $ikp->delete();
        return redirect()->route('ikp.index')->with('success', 'Data IKP berhasil dihapus.');
    }

    /**
     * Mengunduh template Excel untuk IKP.
     *
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function downloadTemplate()
    {
        $fileName = 'template_ikp.xlsx';
        Excel::store(new IkpTemplateExport(), $fileName);
        $filePath = Storage::path($fileName);
        return response()->download($filePath)->deleteFileAfterSend(true);
    }

    /**
     * Mengunggah data dari template Excel.
     *
     * @param Request $request
     * @return \Illuminate\Http->Response
     */
    public function uploadTemplate(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls|max:2048',
        ]);

        try {
            Excel::import(new IkpImport(), $request->file('file'));
            return redirect()->route('ikp.index')->with('success', 'Data IKP berhasil diunggah dari Excel.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengunggah data: ' . $e->getMessage());
        }
    }
}
