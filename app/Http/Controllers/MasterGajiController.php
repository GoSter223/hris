<?php

namespace App\Http\Controllers;

use App\Models\MasterGaji;
use App\Models\DataPegawai; // Import model DataPegawai
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User; // Pastikan ini ada
use Maatwebsite\Excel\Facades\Excel; // Import facade Excel
use App\Exports\MasterGajiExport;

class MasterGajiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            $user = Auth::user();
            if (!$user) {
                return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
            }

            // Role 'operator' memiliki akses penuh ke semua fungsionalitas di sini
            if ($user->role === 'administrator') {
                return $next($request);
            }

            // Slug menu untuk controller ini
            $menuSlug = 'master-gaji'; // Sesuaikan jika slug menu berbeda

            // Dapatkan metode aksi yang sedang dipanggil
            $action = $request->route()->getActionMethod();

            // Cek akses berdasarkan aksi
            switch ($action) {
                case 'index':
                    if (!$user->hasAccessToMenu($menuSlug, 'read')) {
                        return redirect('/dashboard')->with('error', 'Anda tidak memiliki akses untuk melihat Master Gaji.');
                    }
                    break;
                case 'edit':
                case 'update':
                    if (!$user->hasAccessToMenu($menuSlug, 'update')) {
                        return redirect('/dashboard')->with('error', 'Anda tidak memiliki akses untuk mengubah Master Gaji.');
                    }
                    break;
                default: // Jika mencoba mengakses metode lain (create, store, show, destroy)
                    return redirect('/dashboard')->with('error', 'Akses tidak diizinkan untuk aksi ini pada Master Gaji.');
            }
            return $next($request);
        });
    }

    /**
     * Menampilkan daftar master gaji dengan pencarian berdasarkan nip atau Nama Pegawai.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate->Http->Response
     */
    public function index(Request $request)
    {
        $query = MasterGaji::query()->with('dataPegawai');

        if ($request->filled('search')) {
            $searchTerm = $request->input('search');
            $query->whereHas('dataPegawai', function ($q) use ($searchTerm) {
                $q->where('nip', 'like', '%' . $searchTerm . '%')
                    ->orWhere('nama_pegawai', 'like', '%' . $searchTerm . '%');
            });
        }

        $masterGaji = $query->paginate(10); // Menampilkan 10 data per halaman

        return view('master_gaji.index', compact('masterGaji'));
    }

    /**
     * Menampilkan formulir untuk mengedit master gaji.
     *
     * @param  \App\Models\MasterGaji  $masterGaji
     * @return \Illuminate->Http->Response
     */
    public function edit(MasterGaji $masterGaji)
    {
        // Untuk dropdown pegawai di form edit, kita masih butuh semua data pegawai
        $dataPegawai = DataPegawai::orderBy('nama_pegawai')->get();
        return view('master_gaji.edit', compact('masterGaji', 'dataPegawai'));
    }

    /**
     * Memperbarui master gaji di database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\MasterGaji  $masterGaji
     * @return \Illuminate->Http->Response
     */
    public function update(Request $request, MasterGaji $masterGaji)
    {
        $request->validate([
            // data_pegawai_organikplnt_id harus unik, kecuali untuk data yang sedang diupdate itu sendiri
            'data_pegawai_organikplnt_id' => 'required|exists:data_pegawai_organikplnt,id|unique:master_gaji,data_pegawai_organikplnt_id,' . $masterGaji->id,
            'gaji_dasar' => 'numeric|min:0',
            'honorium' => 'numeric|min:0',
            'honorer' => 'numeric|min:0',
            'tarif_grade_p1' => 'nullable|numeric|min:0',
            't_posisi_p2_1a' => 'nullable|numeric|min:0',
            't_posisi_p2_1b' => 'nullable|numeric|min:0',
            't_lokasi' => 'nullable|numeric|min:0',
            't_perumahan' => 'nullable|numeric|min:0',
            't_transportasi' => 'nullable|numeric|min:0',
            't_komunikasi' => 'nullable|numeric|min:0',
            'dplk_dibayar_perusahaan' => 'nullable|numeric|min:0',
            'tunjangan_lainnya1_uraian' => 'nullable|string|max:255',
            'tunjangan_lainnya1_rupiah' => 'nullable|numeric|min:0',
            'tunjangan_lainnya2_uraian' => 'nullable|string|max:255',
            'tunjangan_lainnya2_rupiah' => 'nullable|numeric|min:0',
            'tunjangan_lainnya3_uraian' => 'nullable|string|max:255',
            'tunjangan_lainnya3_rupiah' => 'nullable|numeric|min:0',
            'tunjangan_lainnya4_uraian' => 'nullable|string|max:255',
            'tunjangan_lainnya4_rupiah' => 'nullable|numeric|min:0',
            'jp_perusahaan_persen' => 'nullable|numeric|min:0|max:100',
            'jp_perusahaan_rupiah' => 'nullable|numeric|min:0',
            'jkm_perusahaan_persen' => 'nullable|numeric|min:0|max:100',
            'jkm_perusahaan_rupiah' => 'nullable|numeric|min:0',
            'jkk_perusahaan_persen' => 'nullable|numeric|min:0|max:100',
            'jkk_perusahaan_rupiah' => 'nullable|numeric|min:0',
            'jht_perusahaan_persen' => 'nullable|numeric|min:0|max:100',
            'jht_perusahaan_rupiah' => 'nullable|numeric|min:0',
            'bpjs_kes_perusahaan_persen' => 'nullable|numeric|min:0|max:100',
            'jp_pegawai_persen' => 'nullable|numeric|min:0|max:100',
            'jp_pegawai_rupiah' => 'nullable|numeric|min:0',
            'jht_pegawai_persen' => 'nullable|numeric|min:0|max:100',
            'jht_pegawai_rupiah' => 'nullable|numeric|min:0',
            'bpjs_kes_pegawai_persen' => 'nullable|numeric|min:0|max:100',
            'potongan_koperasi' => 'nullable|numeric|min:0',
            'potongan_bazis' => 'nullable|numeric|min:0',
            'dplk_persero' => 'nullable|numeric|min:0',
            'dplk_dibayar_pegawai_persen' => 'nullable|numeric|min:0|max:100',
            'pot_dplk_pribadi' => 'nullable|numeric|min:0',
            'cop_kendaraan' => 'nullable|numeric|min:0',
            'iuran_peserta' => 'nullable|numeric|min:0',
            'potongan_brpr' => 'nullable|numeric|min:0',
            'sewa_mess' => 'nullable|numeric|min:0',
            'potongan_qurban' => 'nullable|numeric|min:0',
            'potongan_arisan' => 'nullable|numeric|min:0',
            'pot_lainnya1_uraian' => 'nullable|string|max:255',
            'pot_lainnya1_rupiah' => 'nullable|numeric|min:0',
            'pot_lainnya2_uraian' => 'nullable|string|max:255',
            'pot_lainnya2_rupiah' => 'nullable|numeric|min:0',
            'pot_lainnya3_uraian' => 'nullable|string|max:255',
            'pot_lainnya3_rupiah' => 'nullable|numeric|min:0',
            'pot_lainnya4_uraian' => 'nullable|string|max:255',
            'pot_lainnya4_rupiah' => 'nullable|numeric|min:0',
        ]);

        try {
            $masterGaji->update($request->all());
            return redirect()->route('master-gaji.index')->with('success', 'Master Gaji berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui Master Gaji: ' . $e->getMessage())->withInput();
        }
    }

    public function exportExcel(Request $request)
    {
        $query = MasterGaji::query()->with('dataPegawai');

        if ($request->filled('search')) {
            $searchTerm = $request->input('search');
            $query->whereHas('dataPegawai', function ($q) use ($searchTerm) {
                $q->where('nip', 'like', '%' . $searchTerm . '%')
                    ->orWhere('nama_pegawai', 'like', '%' . $searchTerm . '%');
            });
        }

        return Excel::download(new MasterGajiExport($query->get()), 'master_gaji.xlsx');
    }
}
