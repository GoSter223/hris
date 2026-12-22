<?php

namespace App\Http\Controllers;

use App\Models\Tantiem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TantiemController extends Controller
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
     * Menampilkan daftar data Tantiem dengan fitur pencarian dan filter.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Tantiem::query();

        if ($request->filled('tahun')) {
            $query->where('tahun', $request->input('tahun'));
        }

        if ($request->filled('bulan_blth')) {
            $query->where('blth', 'like', $request->input('bulan_blth') . '-%');
        }

        if ($request->filled('search')) {
            $searchTerm = $request->input('search');
            $query->where('nama_pegawai', 'like', '%' . $searchTerm . '%')
                ->orWhere('nip', 'like', '%' . $searchTerm . '%');
        }

        $tantiemData = $query->orderBy('tahun', 'desc')
            ->orderBy('blth', 'desc')->orderBy('nama_pegawai')
            ->paginate(10);

        $years = Tantiem::selectRaw('DISTINCT tahun as year')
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

        return view('tantiem.index', compact('tantiemData', 'years', 'months'));
    }

    /**
     * Menampilkan formulir untuk membuat data Tantiem baru.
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
        return view('tantiem.create', compact('months'));
    }

    /**
     * Menyimpan data Tantiem baru ke database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'tahun' => 'required|numeric|digits:4',
            'blth_bulan' => 'required|string|size:2|regex:/^(0[1-9]|1[0-2])$/',
            'nip' => 'required|string|max:255',
            'nama_pegawai' => 'required|string|max:255',
            'jabatan' => 'nullable|string|max:255',
            'jumlah_tantiem' => 'nullable|numeric',
            'pph21' => 'nullable|numeric',
        ]);

        try {
            $blth = $request->blth_bulan . '-' . $request->tahun;

            Tantiem::create(array_merge($request->except(['blth_bulan']), ['blth' => $blth]));
            return redirect()->route('tantiem.index')->with('success', 'Data Tantiem berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambahkan data: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Menampilkan detail spesifik dari Tantiem.
     *
     * @param  \App\Models\Tantiem  $tantiem
     * @return \Illuminate\Http\Response
     */
    public function show(Tantiem $tantiem)
    {
        $blth_parts = explode('-', $tantiem->blth);
        $tantiem->bulan_display = $blth_parts[0];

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
        return view('tantiem.show', compact('tantiem', 'months'));
    }

    /**
     * Menampilkan formulir untuk mengedit data Tantiem yang sudah ada.
     *
     * @param  \App\Models\Tantiem  $tantiem
     * @return \Illuminate\Http\Response
     */
    public function edit(Tantiem $tantiem)
    {
        $blth_parts = explode('-', $tantiem->blth);
        $tantiem->blth_bulan_edit = $blth_parts[0];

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
        return view('tantiem.edit', compact('tantiem', 'months'));
    }

    /**
     * Memperbarui data Tantiem yang sudah ada di database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Tantiem  $tantiem
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Tantiem $tantiem)
    {
        $request->validate([
            'tahun' => 'required|numeric|digits:4',
            'blth_bulan' => 'required|string|size:2|regex:/^(0[1-9]|1[0-2])$/',
            'nip' => 'required|string|max:255',
            'nama_pegawai' => 'required|string|max:255',
            'jabatan' => 'nullable|string|max:255',
            'jumlah_tantiem' => 'nullable|numeric',
            'pph21' => 'nullable|numeric',
        ]);

        try {
            $blth = $request->blth_bulan . '-' . $request->tahun;

            $tantiem->update(array_merge($request->except(['blth_bulan']), ['blth' => $blth]));
            return redirect()->route('tantiem.index')->with('success', 'Data Tantiem berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui data: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Menghapus data dari database.
     *
     * @param  \App\Models\Tantiem  $tantiem
     * @return \Illuminate->Http->Response
     */
    public function destroy(Tantiem $tantiem)
    {
        try {
            $tantiem->delete();
            return redirect()->route('tantiem.index')->with('success', 'Data Tantiem berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
