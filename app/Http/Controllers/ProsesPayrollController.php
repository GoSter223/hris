<?php

namespace App\Http\Controllers;

use App\Models\ProsesPayroll;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ProsesPayrollExport;
use ZipArchive;

class ProsesPayrollController extends Controller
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
     * Menampilkan daftar data Proses Payroll dengan fitur pencarian dan filter.
     * Display a listing of the Processed Payroll data with search and filter functionality.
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

        $prosesPayroll = $query->orderBy('tahun', 'desc')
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

        return view('proses_payroll.index', compact('prosesPayroll', 'years', 'months'));
    }

    /**
     * Menampilkan detail slip gaji (simulasi PDF viewer).
     * Display the payslip details (simulated PDF viewer).
     *
     * @param  \App\Models\ProsesPayroll  $prosesPayroll
     * @return \Illuminate\Http\Response
     */
    public function show(ProsesPayroll $prosesPayroll)
    {

        return view('proses_payroll.show', compact('prosesPayroll'));
    }

    /**
     * Export data Proses Payroll ke file Excel.
     * Export Processed Payroll data to an Excel file.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function exportExcel(Request $request)
    {
        $query = ProsesPayroll::query();

        if ($request->filled('tahun')) {
            $query->where('tahun', $request->input('tahun'));
        }
        if ($request->filled('bulan')) {
            $query->where('bulan', $request->input('bulan'));
        }
        if ($request->filled('search')) {
            $searchTerm = $request->input('search');
            $query->where('nama', 'like', '%' . $searchTerm . '%')
                ->orWhere('nip', 'like', '%' . $searchTerm . '%');
        }

        return Excel::download(new ProsesPayrollExport($query->get()), 'proses_payroll_' . ($request->tahun ?? 'all') . '_' . ($request->bulan ?? 'all') . '.xlsx');
    }

    public function downloadCollectivePayslips(Request $request)
    {
        $selectedPayslipIds = $request->input('payslip_ids');

        if (empty($selectedPayslipIds)) {
            return redirect()->back()->with('error', 'Tidak ada slip gaji yang dipilih untuk diunduh.');
        }

        $payslips = ProsesPayroll::whereIn('id', $selectedPayslipIds)
            ->whereNotNull('slip_gaji_path')
            ->get();

        if ($payslips->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada slip gaji yang valid untuk diunduh.');
        }

        $zipFileName = 'payslips_kolektif_' . date('Ymd_His') . '.zip';
        $zipFilePath = storage_path('app/public/' . $zipFileName);
        $zip = new ZipArchive;
        if ($zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            foreach ($payslips as $payslip) {
                $filePath = storage_path('app/public/' . $payslip->slip_gaji_path);

                if (file_exists($filePath)) {
                    $fileNameInZip = basename($payslip->slip_gaji_path);
                    $zip->addFile($filePath, $fileNameInZip);
                } else {
                }
            }
            $zip->close();
        } else {
            return redirect()->back()->with('error', 'Gagal membuat file ZIP.');
        }

        if (file_exists($zipFilePath)) {
            return response()->download($zipFilePath)->deleteFileAfterSend(true);
        } else {
            return redirect()->back()->with('error', 'File ZIP tidak ditemukan setelah pembuatan.');
        }
    }
}
