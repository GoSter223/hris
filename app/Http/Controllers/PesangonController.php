<?php

namespace App\Http\Controllers;

use App\Models\Pesangon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PesangonController extends Controller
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
     * Menampilkan daftar data Pesangon dengan fitur pencarian dan filter.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Pesangon::query();

        if ($request->filled('tahun')) {
            $query->where('blth', 'like', '%' . $request->input('tahun'));
        }

        if ($request->filled('bulan')) {
            $query->where('blth', 'like', $request->input('bulan') . '-%');
        }

        if ($request->filled('search')) {
            $searchTerm = $request->input('search');
            $query->where('nama_pegawai', 'like', '%' . $searchTerm . '%')
                ->orWhere('nip', 'like', '%' . $searchTerm . '%');
        }

        $pesangonData = $query->orderBy('blth', 'desc')->orderBy('nama_pegawai')
            ->paginate(10);

        $years = Pesangon::selectRaw('DISTINCT SUBSTRING(blth, 4, 4) as year')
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

        return view('pesangon.index', compact('pesangonData', 'years', 'months'));
    }

    /**
     * Menampilkan formulir untuk membuat data Pesangon baru.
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
        return view('pesangon.create', compact('months'));
    }

    /**
     * Menyimpan data Pesangon baru ke database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate->Http->Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'blth_tahun' => 'required|numeric|digits:4',
            'blth_bulan' => 'required|string|size:2|regex:/^(0[1-9]|1[0-2])$/',
            'nip' => 'required|string|max:255',
            'nama_pegawai' => 'required|string|max:255',
            'rupiah' => 'nullable|numeric',
            'bank' => 'nullable|string|max:255',
            'rekening' => 'nullable|string|max:255',
            'atas_nama' => 'nullable|string|max:255',
        ]);

        try {
            $blth = $request->blth_bulan . '-' . $request->blth_tahun;

            Pesangon::create(array_merge($request->except(['blth_bulan', 'blth_tahun']), ['blth' => $blth]));
            return redirect()->route('pesangon.index')->with('success', 'Data Pesangon berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambahkan data: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Menampilkan detail spesifik dari Pesangon.
     *
     * @param  \App\Models\Pesangon  $pesangon
     * @return \Illuminate->Http->Response
     */
    public function show(Pesangon $pesangon)
    {
        $blth_parts = explode('-', $pesangon->blth);
        $pesangon->bulan_display = $blth_parts[0];
        $pesangon->tahun_display = $blth_parts[1];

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
        return view('pesangon.show', compact('pesangon', 'months'));
    }

    /**
     * Menampilkan formulir untuk mengedit data Pesangon yang sudah ada.
     *
     * @param  \App\Models\Pesangon  $pesangon
     * @return \Illuminate->Http->Response
     */
    public function edit(Pesangon $pesangon)
    {
        $blth_parts = explode('-', $pesangon->blth);
        $pesangon->bulan_edit = $blth_parts[0];
        $pesangon->tahun_edit = $blth_parts[1];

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
        return view('pesangon.edit', compact('pesangon', 'months'));
    }

    /**
     * Memperbarui data Pesangon yang sudah ada di database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Pesangon  $pesangon
     * @return \Illuminate->Http->Response
     */
    public function update(Request $request, Pesangon $pesangon)
    {
        $request->validate([
            'blth_tahun' => 'required|numeric|digits:4',
            'blth_bulan' => 'required|string|size:2|regex:/^(0[1-9]|1[0-2])$/',
            'nip' => 'required|string|max:255',
            'nama_pegawai' => 'required|string|max:255',
            'rupiah' => 'nullable|numeric',
            'bank' => 'nullable|string|max:255',
            'rekening' => 'nullable|string|max:255',
            'atas_nama' => 'nullable|string|max:255',
        ]);

        try {
            $blth = $request->blth_bulan . '-' . $request->blth_tahun;

            $pesangon->update(array_merge($request->except(['blth_bulan', 'blth_tahun']), ['blth' => $blth]));
            return redirect()->route('pesangon.index')->with('success', 'Data Pesangon berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui data: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Menghapus data dari database.
     *
     * @param  \App\Models\Pesangon  $pesangon
     * @return \Illuminate->Http->Response
     */
    public function destroy(Pesangon $pesangon)
    {
        try {
            $pesangon->delete();
            return redirect()->route('pesangon.index')->with('success', 'Data Pesangon berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
