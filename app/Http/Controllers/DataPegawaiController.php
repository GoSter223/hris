<?php

namespace App\Http\Controllers;

use App\Models\DataPegawaiOrganikplnt;
use App\Models\MasterGaji;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DataPegawaiTemplateExport;
use App\Imports\DataPegawaiImport;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use App\Models\User;

class DataPegawaiController extends Controller
{
    private $jenisPegawaiOptions = [
        'BOD',
        'HONOR',
        'KOMISARIS',
        'KOMITE AUDIT',
        'OJT',
        'ORGANIK',
        'PLN',
        'PROHIRE',
        'SEKDEKOM',
        'TUGAS KARYA',
        'TUGAS KERJA'
    ];
    private $jenisMutasiOptions = [
        'Pegawai Baru',
        'Pegawai Mutasi'
    ];
    private $aksesDeviceOptions = [
        'Android',
        'IOS'
    ];
    private $penempatanOptions = [
        'KANTOR PUSAT',
        'REGION KALBAR',
        'REGION KALSELTENG',
        'REGION KALTIMRA',
        'REGION SULUTENGGO',
        'REGION SULSELRABAR',
        'REGION NUSA TENGGARA',
        'REGION MALUKU - PAPUA',
        'PLTMG BANGKANAI',
        'AREA BERAU',
        'PROJECT ULD TERSEBAR KALSELTENG',
        'SITE MASOHI',
        'AREA GORONTALO',
        'AREA AMBON',
        'SITE BIAK',
        'SITE MANOKWARI',
        'AREA JAYAPURA',
        'SITE TERNATE',
        'SITE SINGKAWANG',
        'AREA BANJARMASIN',
        'AREA BARABAI',
        'AREA PALANGKARAYA',
        'AREA KUALA KAPUAS',
        'SITE MELAK',
        'SITE SANGGAU',
        'AREA PALU',
        'SITE KETAPANG',
        'SITE SAMARINDA',
        'SITE BONTANG',
        'SITE TARAKAN',
        'AREA BALIKPAPAN',
        'AREA MANADO',
        'SITE WATAMPONE & PALOPO',
        'AREA KENDARI',
        'SITE PLTU PUNAGAYA',
        'AREA KUPANG',
        'SITE PLTU TALIWANG',
        'SITE SAUMLAKI',
        'SITE SOFIFI',
        'SITE TOBELO',
        'SITE TUAL',
        'SITE MERAUKE',
        'SITE NABIRE',
        'SITE TIMIKA',
        'SITE WAMENA',
        'KANTOR PERWAKILAN PLNT',
        'SITE PLTU MALINAU',
        'KANTOR REGION SULAWESI 2',
        'SITE SUMBAWA',
        'KANTOR SITE BIMA',
        'KANTOR SITE TOLI TOLI',
        'SITE TOLI TOLI',
        'SITE SORONG',
        'SITE TELAGA',
        'SITE PLTU BARRU',
        'PUTUSSIBAU',
        'SITE MAMUJU',
        'AREA PANGKALANBUN',
        'SITE SERUI',
        'KANTOR CABANG',
        'KANTOR BALIKPAPAN',
        'KANTOR CABANG BALIKPAPAN',
        'KANTOR BALIKPAPAN',
        'KANTOR NUSA TENGGARA',
        'KANTOR',
        'REGION KALIMANTAN'
    ];
    private $pendidikanOptions = [
        '-',
        'SD/Sederajat',
        'SMP/Sederajat',
        'SMA/Sederajat',
        'Diploma I',
        'Diploma II',
        'Diploma III',
        'S-1',
        'S-2',
        'S-3'
    ];

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            $user = Auth::user();

            // Jika user belum terautentikasi (seharusnya ditangkap oleh middleware 'auth', tapi sebagai jaga-jaga)
            if (!$user) {
                return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
            }

            if ($user->role === 'administrator') {
                return $next($request);
            }

            $menuSlug = 'data-pegawai';

            $action = $request->route()->getActionMethod();

            switch ($action) {
                case 'index':
                case 'show':
                    if (!$user->hasAccessToMenu($menuSlug, 'read')) {
                        return redirect('/dashboard')->with('error', 'Anda tidak memiliki akses untuk melihat Data Pegawai.');
                    }
                    break;
                case 'create':
                case 'store':
                case 'downloadTemplate': // Tambahkan ini untuk akses download
                case 'uploadTemplate':   // Tambahkan ini untuk akses upload
                    if (!$user->hasAccessToMenu($menuSlug, 'create')) { // Asumsikan create permission mencakup download/upload
                        return redirect('/dashboard')->with('error', 'Anda tidak memiliki akses untuk menambah/mengelola Data Pegawai.');
                    }
                    break;
                case 'edit':
                case 'update':
                    if (!$user->hasAccessToMenu($menuSlug, 'update')) {
                        return redirect('/dashboard')->with('error', 'Anda tidak memiliki akses untuk mengubah Data Pegawai.');
                    }
                    break;
                case 'destroy':
                    if (!$user->hasAccessToMenu($menuSlug, 'delete')) {
                        return redirect('/dashboard')->with('error', 'Anda tidak memiliki akses untuk menghapus Data Pegawai.');
                    }
                    break;
            }
            return $next($request);
        });
    }

    public function index(Request $request)
    {
        $query = DataPegawaiOrganikplnt::query();

        if ($request->filled('search')) {
            $searchTerm = $request->input('search');
            $query->where('nama_pegawai', 'like', '%' . $searchTerm . '%')
                ->orWhere('nip', 'like', '%' . $searchTerm . '%');
        }

        $dataPegawai = $query->orderBy('nama_pegawai')
            ->paginate(10);

        return view('data-pegawai.index', compact('dataPegawai'));
    }

    public function create()
    {
        $jenisPegawaiOptions = $this->jenisPegawaiOptions;
        $jenisMutasiOptions = $this->jenisMutasiOptions;
        $aksesDeviceOptions = $this->aksesDeviceOptions;
        $penempatanOptions = $this->penempatanOptions;
        $pendidikanOptions = $this->pendidikanOptions;

        return view('data-pegawai.create', compact(
            'jenisPegawaiOptions',
            'jenisMutasiOptions',
            'aksesDeviceOptions',
            'penempatanOptions',
            'pendidikanOptions'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required|string|max:255|unique:data_pegawai_organikplnt,nip', // Ubah ke data_pegawai_organikplnt
            'nama_pegawai' => 'required|string|max:255',
            'jenis_pegawai' => 'nullable|string|in:' . implode(',', $this->jenisPegawaiOptions),
            'jenis_mutasi' => 'nullable|string|in:' . implode(',', $this->jenisMutasiOptions),
            'akses_device' => 'nullable|string|in:' . implode(',', $this->aksesDeviceOptions),
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'jabatan' => 'nullable|string|max:255',
            'penempatan' => 'nullable|string|in:' . implode(',', $this->penempatanOptions),
            'grade' => 'nullable|string|max:255',
            'pendidikan' => 'nullable|string|in:' . implode(',', $this->pendidikanOptions),
            'jurusan' => 'nullable|string|max:255',
            'bank' => 'nullable|string|max:255',
            'no_rekening' => 'nullable|string|max:255',
            'atas_nama' => 'nullable|string|max:255',
            'tgl_masuk' => 'required|date',
            'tgl_capeg' => 'nullable|date',
            'tgl_pegawai' => 'nullable|date',
            'project' => 'nullable|string|max:255',
            'email1' => 'nullable|email|max:255|unique:data_pegawai_organikplnt,email1', // Ubah ke data_pegawai_organikplnt
            'email2' => 'nullable|email|max:255',
        ]);
        $dataPegawai = DataPegawaiOrganikplnt::create($request->all());

        MasterGaji::create([
            'data_pegawai_organikplnt_id' => $dataPegawai->id,
            'gaji_pokok' => 0,
            'tunjangan' => 0,
            'potongan' => 0,
            'gaji_dasar' => 0,
            'honorium' => 0,
            'honorer' => 0,
            'tarif_grade_p1' => 0,
            't_posisi_p2_1a' => 0,
            't_posisi_p2_1b' => 0,
            't_lokasi' => 0,
            't_perumahan' => 0,
            't_transportasi' => 0,
            't_komunikasi' => 0,
            'dplk_dibayar_perusahaan' => 0,
            'tunjangan_lainnya1_uraian' => null,
            'tunjangan_lainnya1_rupiah' => 0,
            'tunjangan_lainnya2_uraian' => null,
            'tunjangan_lainnya2_rupiah' => 0,
            'tunjangan_lainnya3_uraian' => null,
            'tunjangan_lainnya3_rupiah' => 0,
            'tunjangan_lainnya4_uraian' => null,
            'tunjangan_lainnya4_rupiah' => 0,
            'jp_perusahaan_persen' => 0,
            'jp_perusahaan_rupiah' => 0,
            'jkm_perusahaan_persen' => 0,
            'jkm_perusahaan_rupiah' => 0,
            'jkk_perusahaan_persen' => 0,
            'jkk_perusahaan_rupiah' => 0,
            'jht_perusahaan_persen' => 0,
            'jht_perusahaan_rupiah' => 0,
            'bpjs_kes_perusahaan_persen' => 0,
            'jp_pegawai_persen' => 0,
            'jp_pegawai_rupiah' => 0,
            'jht_pegawai_persen' => 0,
            'jht_pegawai_rupiah' => 0,
            'bpjs_kes_pegawai_persen' => 0,
            'potongan_koperasi' => 0,
            'potongan_bazis' => 0,
            'dplk_persero' => 0,
            'dplk_dibayar_pegawai_persen' => 0,
            'pot_dplk_pribadi' => 0,
            'cop_kendaraan' => 0,
            'iuran_peserta' => 0,
            'potongan_brpr' => 0,
            'sewa_mess' => 0,
            'potongan_qurban' => 0,
            'potongan_arisan' => 0,
            'pot_lainnya1_uraian' => null,
            'pot_lainnya1_rupiah' => 0,
            'pot_lainnya2_uraian' => null,
            'pot_lainnya2_rupiah' => 0,
            'pot_lainnya3_uraian' => null,
            'pot_lainnya3_rupiah' => 0,
            'pot_lainnya4_uraian' => null,
            'pot_lainnya4_rupiah' => 0,
            // Pastikan semua field master gaji lainnya diinisialisasi dengan nilai default (0 atau null)
        ]);

        try {
            DataPegawaiOrganikplnt::create($request->all());
            return redirect()->route('pegawai.data-pegawai.index')->with('success', 'Data Pegawai berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambahkan data: ' . $e->getMessage())->withInput();
        }
    }

    public function show(DataPegawaiOrganikplnt $dataPegawai)
    {
        $jenisPegawaiOptions = $this->jenisPegawaiOptions;
        $jenisMutasiOptions = $this->jenisMutasiOptions;
        $aksesDeviceOptions = $this->aksesDeviceOptions;
        $penempatanOptions = $this->penempatanOptions;
        $pendidikanOptions = $this->pendidikanOptions;

        return view('data-pegawai.show', compact(
            'dataPegawai',
            'jenisPegawaiOptions',
            'jenisMutasiOptions',
            'aksesDeviceOptions',
            'penempatanOptions',
            'pendidikanOptions'
        ));
    }

    public function edit(DataPegawaiOrganikplnt $dataPegawai)
    {
        $jenisPegawaiOptions = $this->jenisPegawaiOptions;
        $jenisMutasiOptions = $this->jenisMutasiOptions;
        $aksesDeviceOptions = $this->aksesDeviceOptions;
        $penempatanOptions = $this->penempatanOptions;
        $pendidikanOptions = $this->pendidikanOptions;

        return view('data-pegawai.edit', compact(
            'dataPegawai',
            'jenisPegawaiOptions',
            'jenisMutasiOptions',
            'aksesDeviceOptions',
            'penempatanOptions',
            'pendidikanOptions'
        ));
    }

    public function update(Request $request, DataPegawaiOrganikplnt $dataPegawai)
    {
        $request->validate([
            'nip' => 'required|string|max:255|unique:data_pegawai_organikplnt,nip,' . $dataPegawai->id, // Ubah ke data_pegawai_organikplnt
            'nama_pegawai' => 'required|string|max:255',
            'jenis_pegawai' => 'nullable|string|in:' . implode(',', $this->jenisPegawaiOptions),
            'jenis_mutasi' => 'nullable|string|in:' . implode(',', $this->jenisMutasiOptions),
            'akses_device' => 'nullable|string|in:' . implode(',', $this->aksesDeviceOptions),
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'jabatan' => 'nullable|string|max:255',
            'penempatan' => 'nullable|string|in:' . implode(',', $this->penempatanOptions),
            'grade' => 'nullable|string|max:255',
            'pendidikan' => 'nullable|string|in:' . implode(',', $this->pendidikanOptions),
            'jurusan' => 'nullable|string|max:255',
            'bank' => 'nullable|string|max:255',
            'no_rekening' => 'nullable|string|max:255',
            'atas_nama' => 'nullable|string|max:255',
            'tgl_masuk' => 'required|date',
            'tgl_capeg' => 'nullable|date',
            'tgl_pegawai' => 'nullable|date',
            'project' => 'nullable|string|max:255',
            'email1' => 'nullable|email|max:255|unique:data_pegawai_organikplnt,email1,' . $dataPegawai->id, // Ubah ke data_pegawai_organikplnt
            'email2' => 'nullable|email|max:255',
        ]);

        try {
            $dataPegawai->update($request->all());
            return redirect()->route('pegawai.data-pegawai.index')->with('success', 'Data Pegawai berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui data: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(DataPegawaiOrganikplnt $dataPegawai)
    {
        try {
            $dataPegawai->delete();
            return redirect()->route('pegawai.data-pegawai.index')->with('success', 'Data Pegawai berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    public function downloadTemplate()
    {
        $fileName = 'template_data_pegawai_organikplnt.xlsx';
        // Buat instance export dengan opsi dropdown
        $export = new DataPegawaiTemplateExport(
            $this->jenisPegawaiOptions,
            $this->jenisMutasiOptions,
            $this->aksesDeviceOptions,
            $this->penempatanOptions,
            $this->pendidikanOptions
        );
        Excel::store($export, $fileName); // Simpan sementara

        $filePath = Storage::path($fileName);
        return response()->download($filePath)->deleteFileAfterSend(true); // Unduh dan hapus
    }

    public function uploadTemplate(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls|max:2048',
        ]);

        try {
            // Lewatkan opsi dropdown ke importer untuk validasi
            $import = new DataPegawaiImport();
            Excel::import($import, $request->file('file'));
            return redirect()->route('pegawai.data-pegawai.index')->with('success', 'Data Pegawai berhasil diunggah dari Excel.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengunggah data: ' . $e->getMessage());
        }
    }
}
