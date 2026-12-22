<?php

namespace App\Http\Controllers;

use App\Models\ProsesPayroll;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanPayroll\GajiPegawaiExport;
use App\Exports\LaporanPayroll\PotonganPegawaiExport;
use App\Exports\LaporanPayroll\GajiHonoriumExport;
use App\Exports\LaporanPayroll\PotonganHonoriumExport;
use App\Exports\LaporanPayroll\RekapitulasiExport;

class LaporanPayrollController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            $user = Auth::user();
            if (!$user) {
                return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
            }

            if ($user->role === 'operator' || $user->role === 'administrator') {
                return $next($request);
            }

            return redirect('/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        });
    }

    /**
     * Menampilkan daftar data Laporan Payroll dengan fitur pencarian dan filter.
     * Display a listing of the Payroll Report data with search and filter functionality.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = ProsesPayroll::query();

        if ($request->filled('search')) {
            $searchTerm = $request->input('search');
            $query->where('nama', 'like', '%' . $searchTerm . '%')
                ->orWhere('nip', 'like', '%' . $searchTerm . '%');
        }

        if ($request->filled('tahun')) {
            $query->where('tahun', $request->input('tahun'));
        }

        if ($request->filled('bulan')) {
            $query->where('bulan', $request->input('bulan'));
        }

        $laporanPayroll = $query->orderBy('tahun', 'desc')
            ->orderBy('bulan', 'desc')
            ->orderBy('nama')
            ->paginate(10);
        $years = ProsesPayroll::select('tahun')->distinct()->orderBy('tahun', 'desc')->pluck('tahun')->toArray();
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

        return view('laporan_payroll.index', compact('laporanPayroll', 'years', 'months'));
    }

    /**
     * Mengunduh laporan gaji pegawai (semua field).
     * Downloads the employee salary report (all fields).
     *
     * @param \Illuminate\Http\Request $request
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function exportGajiPegawai(Request $request)
    {
        $query = ProsesPayroll::query();
        if ($request->filled('tahun')) {
            $query->where('tahun', $request->input('tahun'));
        }
        if ($request->filled('bulan')) {
            $query->where('bulan', $request->input('bulan'));
        }
        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->input('search') . '%')->orWhere('nip', 'like', '%' . $request->input('search') . '%');
        }

        return Excel::download(new GajiPegawaiExport($query->get()), 'laporan_gaji_pegawai_' . ($request->tahun ?? 'all') . '_' . ($request->bulan ?? 'all') . '.xlsx');
    }

    /**
     * Mengunduh laporan potongan pegawai.
     * Downloads the employee deductions report.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function exportPotonganPegawai(Request $request)
    {
        $query = ProsesPayroll::query();
        if ($request->filled('tahun')) {
            $query->where('tahun', $request->input('tahun'));
        }
        if ($request->filled('bulan')) {
            $query->where('bulan', $request->input('bulan'));
        }
        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->input('search') . '%')->orWhere('nip', 'like', '%' . $request->input('search') . '%');
        }

        return Excel::download(new PotonganPegawaiExport($query->get()), 'laporan_potongan_pegawai_' . ($request->tahun ?? 'all') . '_' . ($request->bulan ?? 'all') . '.xlsx');
    }

    /**
     * Mengunduh laporan gaji honorium.
     * Downloads the honorarium salary report.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function exportGajiHonorium(Request $request)
    {
        $query = ProsesPayroll::query();
        if ($request->filled('tahun')) {
            $query->where('tahun', $request->input('tahun'));
        }
        if ($request->filled('bulan')) {
            $query->where('bulan', $request->input('bulan'));
        }
        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->input('search') . '%')->orWhere('nip', 'like', '%' . $request->input('search') . '%');
        }

        return Excel::download(new GajiHonoriumExport($query->get()), 'laporan_gaji_honorium_' . ($request->tahun ?? 'all') . '_' . ($request->bulan ?? 'all') . '.xlsx');
    }

    /**
     * Mengunduh laporan potongan honorium.
     * Downloads the honorarium deductions report.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function exportPotonganHonorium(Request $request)
    {
        $query = ProsesPayroll::query();
        if ($request->filled('tahun')) {
            $query->where('tahun', $request->input('tahun'));
        }
        if ($request->filled('bulan')) {
            $query->where('bulan', $request->input('bulan'));
        }
        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->input('search') . '%')->orWhere('nip', 'like', '%' . $request->input('search') . '%');
        }

        return Excel::download(new PotonganHonoriumExport($query->get()), 'laporan_potongan_honorium_' . ($request->tahun ?? 'all') . '_' . ($request->bulan ?? 'all') . '.xlsx');
    }

    /**
     * Mengunduh laporan rekapitulasi.
     * Downloads the recapitulation report.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function exportRekapitulasi(Request $request)
    {
        $query = ProsesPayroll::query();
        if ($request->filled('tahun')) {
            $query->where('tahun', $request->input('tahun'));
        }
        if ($request->filled('bulan')) {
            $query->where('bulan', $request->input('bulan'));
        }
        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->input('search') . '%')->orWhere('nip', 'like', '%' . $request->input('search') . '%');
        }

        return Excel::download(new RekapitulasiExport($query->get()), 'laporan_rekapitulasi_' . ($request->tahun ?? 'all') . '_' . ($request->bulan ?? 'all') . '.xlsx');
    }
}
