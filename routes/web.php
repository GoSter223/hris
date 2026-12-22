<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IkpController;
use App\Http\Controllers\IksController;
use App\Http\Controllers\ThrController;
use App\Http\Controllers\CutiController;
use App\Http\Controllers\IzinController;
use App\Http\Controllers\NaturaController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\SptMasaController;
use App\Http\Controllers\SuplisiController;
use App\Http\Controllers\TantiemController;
use App\Http\Controllers\BebanPphController;
use App\Http\Controllers\KonsumsiController;
use App\Http\Controllers\PesangonController;
use App\Http\Controllers\BiayaSppdController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ListPajakController;
use App\Http\Controllers\MasterGajiController;
use App\Http\Controllers\MasterKotaController;
use App\Http\Controllers\MenuAccessController;
use App\Http\Controllers\PendMutasiController;
use App\Http\Controllers\SptTahunanController;
use App\Http\Controllers\DataPegawaiController;
use App\Http\Controllers\MutasiPajakController;
use App\Http\Controllers\RincianSppdController;
use App\Http\Controllers\ValidasiSppdController;
use App\Http\Controllers\BantuanMutasiController;
use App\Http\Controllers\MasterMappingController;
use App\Http\Controllers\PengaturanKppController;
use App\Http\Controllers\ProsesPayrollController;
use App\Http\Controllers\SppdSiapBayarController;
use App\Http\Controllers\TunjanganCutiController;
use App\Http\Controllers\LaporanPayrollController;
use App\Http\Controllers\PembayaranSppdController;
use App\Http\Controllers\MonitoringApprovalController;
use App\Http\Controllers\RestitusiController;
use App\Http\Controllers\PembayaranRestitusiController;
use App\Http\Controllers\SptTahunanManualController;
use App\Http\Controllers\TunjanganWinduanController;
use App\Http\Controllers\Admin\MasterData\AreaController;
use App\Http\Controllers\Admin\MasterData\UnitController;
use App\Http\Controllers\Admin\MasterData\LoginController;
use App\Http\Controllers\Admin\MasterData\RegionController;
use App\Http\Controllers\Admin\MasterData\VendorController;
use App\Http\Controllers\Admin\MasterData\ProjectController;
use App\Http\Controllers\kepegawaian\master_data\SukuController;
use App\Http\Controllers\kepegawaian\master_data\AgamaController;
use App\Http\Controllers\kepegawaian\master_data\GradeController;
use App\Http\Controllers\kepegawaian\master_data\TitleController;
use App\Http\Controllers\Admin\MasterData\UnitPelaksanaController;
use App\Http\Controllers\kepegawaian\master_data\NegaraController;
use App\Http\Controllers\kepegawaian\master_data\EEGroupController;
use App\Http\Controllers\kepegawaian\master_data\GolDarahController;
use App\Http\Controllers\kepegawaian\master_data\PlnGroupController;
use App\Http\Controllers\kepegawaian\master_data\ProvinsiController;
use App\Http\Controllers\kepegawaian\master_data\JenisDplkController;
use App\Http\Controllers\kepegawaian\master_data\PekerjaanController;
use App\Http\Controllers\kepegawaian\master_data\EESubgroupController;
use App\Http\Controllers\kepegawaian\master_data\GelarDepanController;
use App\Http\Controllers\kepegawaian\master_data\CompanyCodeController;
use App\Http\Controllers\kepegawaian\master_data\JenisAlamatController;
use App\Http\Controllers\kepegawaian\master_data\StatusNikahController;
use App\Http\Controllers\kepegawaian\master_data\BusinessAreaController;
use App\Http\Controllers\kepegawaian\master_data\JenisKelaminController;
use App\Http\Controllers\kepegawaian\master_data\GelarBelakangController;
use App\Http\Controllers\kepegawaian\master_data\JenisKeluargaController;
use App\Http\Controllers\kepegawaian\master_data\JenisPendidikanController;
use App\Http\Controllers\Admin\MasterData\UserController as AdminUserController;
use App\Http\Controllers\kepegawaian\master_data\KeteranganPendidikanController;
use App\Http\Controllers\kepegawaian\master_data\StatusKewarganegaraanController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'index')->name('login')->middleware('guest');
    Route::post('/login', 'authenticate');
    Route::get('/logout', 'logout')->name('logout')->middleware('auth');
});


Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('title', TitleController::class);
    Route::resource('gelar-depan', GelarDepanController::class);
    Route::resource('gelar-belakang', GelarBelakangController::class);
    Route::resource('negara', NegaraController::class);
    Route::resource('jenis-kelamin', JenisKelaminController::class);
    Route::resource('agama', AgamaController::class);
    Route::resource('status-nikah', StatusNikahController::class);
    Route::resource('status-kewarganegaraan', StatusKewarganegaraanController::class);
    Route::prefix('admin/master_data')->name('admin.master_data.')->group(function () {
        Route::resource('users', AdminUserController::class);
        Route::resource('unit_pelaksana', UnitPelaksanaController::class);
    });
    Route::resource('gol-darah', GolDarahController::class);
    Route::resource('jenis-dplk', JenisDplkController::class);
    Route::resource('suku', SukuController::class);
    Route::resource('jenis-alamat', JenisAlamatController::class);
    Route::resource('provinsi', ProvinsiController::class);
    Route::resource('jenis-keluarga', JenisKeluargaController::class);
    Route::resource('pekerjaan', PekerjaanController::class);
    Route::resource('pln-group', PlnGroupController::class);
    Route::resource('keterangan-pendidikan', KeteranganPendidikanController::class);
    Route::resource('satuan', \App\Http\Controllers\kepegawaian\master_data\SatuanController::class);
    Route::resource('jenis-pendidikan', JenisPendidikanController::class);
    Route::resource('grade', GradeController::class);
    Route::resource('ee-group', EEGroupController::class);
    Route::resource('ee-subgroup', EESubgroupController::class);
    Route::resource('company-code', CompanyCodeController::class);
    Route::resource('business-area', BusinessAreaController::class);
    Route::resource('posisi-kunci', \App\Http\Controllers\kepegawaian\master_data\PosisiKunciController::class);
    Route::resource('jenis-asuransi', \App\Http\Controllers\kepegawaian\master_data\JenisAsuransiController::class);
    Route::resource('keterangan-mutasi', \App\Http\Controllers\kepegawaian\master_data\KeteranganMutasiController::class);
    Route::resource('alasan-berhenti', \App\Http\Controllers\kepegawaian\master_data\AlasanBerhentiController::class);
    Route::resource('jenjang-jabatan', \App\Http\Controllers\kepegawaian\master_data\JenjangJabatanController::class);
    Route::get('personal-data', [\App\Http\Controllers\kepegawaian\PersonalDataController::class, 'index'])->name('personal-data.index');
    Route::get('personal-data/create', [\App\Http\Controllers\kepegawaian\PersonalDataController::class, 'create'])->name('personal-data.create');
    Route::post('personal-data', [\App\Http\Controllers\kepegawaian\PersonalDataController::class, 'store'])->name('personal-data.store');
    Route::get('personal-data/{id}/edit', [\App\Http\Controllers\kepegawaian\PersonalDataController::class, 'edit'])->name('personal-data.edit');
    Route::put('personal-data/{id}', [\App\Http\Controllers\kepegawaian\PersonalDataController::class, 'update'])->name('personal-data.update');
    Route::delete('personal-data/{id}', [\App\Http\Controllers\kepegawaian\PersonalDataController::class, 'destroy'])->name('personal-data.destroy');
    Route::get('pemberhentian', [\App\Http\Controllers\kepegawaian\PemberhentianController::class, 'index'])->name('pemberhentian.index');
    Route::get('pemberhentian/create', [\App\Http\Controllers\kepegawaian\PemberhentianController::class, 'create'])->name('pemberhentian.create');
    Route::get('pemberhentian/search', [\App\Http\Controllers\kepegawaian\PemberhentianController::class, 'searchPegawai'])->name('pemberhentian.search');
    Route::get('pemberhentian/pegawai/{pegawai}', [\App\Http\Controllers\kepegawaian\PemberhentianController::class, 'pegawaiDetail'])->name('pemberhentian.pegawai');
    Route::post('pemberhentian', [\App\Http\Controllers\kepegawaian\PemberhentianController::class, 'store'])->name('pemberhentian.store');
    Route::get('pemberhentian/{pemberhentian}/edit', [\App\Http\Controllers\kepegawaian\PemberhentianController::class, 'edit'])->name('pemberhentian.edit');
    Route::put('pemberhentian/{pemberhentian}', [\App\Http\Controllers\kepegawaian\PemberhentianController::class, 'update'])->name('pemberhentian.update');
    Route::delete('pemberhentian/{pemberhentian}', [\App\Http\Controllers\kepegawaian\PemberhentianController::class, 'destroy'])->name('pemberhentian.destroy');
    // POS Management
    Route::resource('pos-management', \App\Http\Controllers\kepegawaian\PosManagementController::class)->except(['show']);
    Route::resource('kabupaten', \App\Http\Controllers\kepegawaian\master_data\KabupatenController::class);
    Route::resource('reason', \App\Http\Controllers\kepegawaian\master_data\ReasonController::class);
    Route::get('edit-profile', [AdminUserController::class, 'editProfile']);
    Route::get('edit-profile', [AdminUserController::class, 'editProfile']);
    Route::prefix('menu-access')
        ->name('menu-access.')
        ->middleware('administrator')
        ->group(function () {
            Route::get('/', [MenuAccessController::class, 'index'])->name('index');
            Route::get('/{user}/edit', [MenuAccessController::class, 'edit'])->name('edit');
            Route::put('/{user}', [MenuAccessController::class, 'update'])->name('update');
        });
    Route::prefix('pegawai')->name('pegawai.')->group(function () {
        Route::resource('data-pegawai', DataPegawaiController::class);
        Route::get('data-pegawai/download-template', [DataPegawaiController::class, 'downloadTemplate'])->name('data-pegawai.download-template');
        Route::post('data-pegawai/upload-template', [DataPegawaiController::class, 'uploadTemplate'])->name('data-pegawai.upload-template');
    });

    Route::prefix('perpajakan')->group(function () {
        //BEBAN PPH
        Route::get('/beban-pph', [BebanPphController::class, 'index'])->name('bebanPph');
        Route::get('/spt-masa', [SptMasaController::class, 'index'])->name('sptMasa');
        Route::get('/spt-tahunan-1', [SptTahunanController::class, 'index'])->name('sptTahunan');
        Route::get('/spt-tahunan-manual', [SptTahunanManualController::class, 'index'])->name('sptTahunanManual');

        Route::get('/pengaturan-kkp', [PengaturanKppController::class, 'index'])->name('pengaturanKpp');
        Route::get('/pengaturan-kkp/create', [PengaturanKppController::class, 'create'])->name('pengaturanKpp.create');
        Route::post('/pengaturan-kkp', [PengaturanKppController::class, 'store'])->name('pengaturanKpp.store');
        Route::get('/pengaturan-kkp/{pengaturanKpp}/edit', [PengaturanKppController::class, 'edit'])->name('pengaturanKpp.edit');
        Route::post('/pengaturan-kkp/update/{pengaturanKpp}', [PengaturanKppController::class, 'update'])->name('pengaturanKpp.update');
        Route::post('/pengaturan-kkp/{pengaturanKpp}', [PengaturanKppController::class, 'destroy'])->name('pengaturanKpp.destroy');

        Route::get('/master-mapping', [MasterMappingController::class, 'index'])->name('masterMapping');
        Route::get('/netto-pph-mutasi-masuk', [MutasiPajakController::class, 'indexMasuk'])->name('nettoPphMutasiMasuk');
        Route::get('/netto-pph-mutasi-keluar', [MutasiPajakController::class, 'indexKeluar'])->name('nettoPphMutasiKeluar');

        Route::get('/listPajak', [ListPajakController::class, 'index'])->name('listPajak');
        Route::get('/listPajak/create', [ListPajakController::class, 'create'])->name('listPajak.create');
        Route::post('/listPajak/store', [ListPajakController::class, 'store'])->name('listPajak.store');
        Route::post('/listPajak/destroy/{id}', [ListPajakController::class, 'destroy'])->name('listPajak.destroy');
    });
    Route::get('/dashboard', [DashboardController::class, 'chart'])->name('dashboard');

    // KONSUMSI - Menu terpisah
    Route::resource('konsumsi', KonsumsiController::class);

    Route::prefix('payroll')->middleware(['auth'])->group(function () {
        Route::resource('pend-mutasi', PendMutasiController::class);

        // Tambahkan ini untuk download template
        Route::get('pend-mutasi/download-template', [PendMutasiController::class, 'downloadTemplate'])
            ->name('pend-mutasi.download-template');

        // Kalau perlu, untuk upload template juga
        Route::post('pend-mutasi/upload-template', [PendMutasiController::class, 'uploadTemplate'])
            ->name('pend-mutasi.upload-template');
        // Tunjangan Cuti
        Route::resource('tunjangan-cuti', TunjanganCutiController::class)->except(['create', 'store', 'edit', 'update']);
        Route::get('tunjangan-cuti/download-template', [TunjanganCutiController::class, 'downloadTemplate'])->name('tunjangan-cuti.download-template');
        Route::post('tunjangan-cuti/upload-template', [TunjanganCutiController::class, 'uploadTemplate'])->name('tunjangan-cuti.upload-template');
        // IKS 
        Route::resource('iks', IksController::class);
        Route::delete('/iks/{iks}', [IksController::class, 'destroy'])->name('iks.destroy');
        Route::get('iks/download-template', [IksController::class, 'downloadTemplate'])->name('iks.download-template');
        Route::post('iks/upload-template', [IksController::class, 'uploadTemplate'])->name('iks.upload-template');
        //IKP
        Route::resource('ikp', IkpController::class)->except(['create', 'store', 'edit', 'update', 'destroy']);
        Route::get('ikp/download-template', [IkpController::class, 'downloadTemplate'])->name('ikp.download-template');
        Route::post('ikp/upload-template', [IkpController::class, 'uploadTemplate'])->name('ikp.upload-template');
        // Suplisi
        Route::resource('suplisi', SuplisiController::class);
        Route::get('suplisi/download-template', [SuplisiController::class, 'downloadTemplate'])->name('suplisi.download-template');
        Route::post('suplisi/upload-template', [SuplisiController::class, 'uploadTemplate'])->name('suplisi.upload-template');
        //THR
        Route::resource('thr', ThrController::class)->except(['create', 'store', 'edit', 'update']); // Hanya index, show, destroy
        Route::get('thr/download-template', [ThrController::class, 'downloadTemplate'])->name('thr.download-template');
        Route::post('thr/upload-template', [ThrController::class, 'uploadTemplate'])->name('thr.upload-template');
        // Tunjangan Winduan
        Route::resource('tunjangan-winduan', TunjanganWinduanController::class)->except(['create', 'store', 'edit', 'update']);
        Route::get('tunjangan-winduan/download-template', [TunjanganWinduanController::class, 'downloadTemplate'])->name('tunjangan-winduan.download-template');
        Route::post('tunjangan-winduan/upload-template', [TunjanganWinduanController::class, 'uploadTemplate'])->name('tunjangan-winduan.upload-template');
        // Natura
        Route::resource('natura', NaturaController::class);
        Route::get('natura/download-template', [NaturaController::class, 'downloadTemplate'])->name('natura.download-template');
        Route::post('natura/upload-template', [NaturaController::class, 'uploadTemplate'])->name('natura.upload-template');
        // Master Gaji
        Route::resource('master-gaji', MasterGajiController::class)->except(['create', 'store', 'show', 'destroy']);
        Route::get('master-gaji/export', [MasterGajiController::class, 'exportExcel'])->name('master-gaji.export');
        // Pesangon
        Route::resource('pesangon', PesangonController::class);
        //tantiem
        Route::resource('tantiem', TantiemController::class);
        // Proses Payroll
        Route::resource('proses-payroll', ProsesPayrollController::class)->only(['index', 'show']);
        Route::get('proses-payroll/export', [ProsesPayrollController::class, 'exportExcel'])->name('proses-payroll.export');
        Route::post('proses-payroll/collective-download', [ProsesPayrollController::class, 'downloadCollectivePayslips'])->name('proses-payroll.collective-download');

        // Laporan Payroll
        Route::prefix('laporan-payroll')->name('laporan-payroll.')->group(function () {
            Route::get('/', [LaporanPayrollController::class, 'index'])->name('index');
            Route::get('export-gaji-pegawai', [LaporanPayrollController::class, 'exportGajiPegawai'])->name('export-gaji-pegawai');
            Route::get('export-potongan-pegawai', [LaporanPayrollController::class, 'exportPotonganPegawai'])->name('export-potongan-pegawai');
            Route::get('export-gaji-honorium', [LaporanPayrollController::class, 'exportGajiHonorium'])->name('export-gaji-honorium');
            Route::get('export-potongan-honorium', [LaporanPayrollController::class, 'exportPotonganHonorium'])->name('export-potongan-honorium');
            Route::get('export-rekapitulasi', [LaporanPayrollController::class, 'exportRekapitulasi'])->name('export-rekapitulasi');
        });
    });

    // PERPAJAKAN
    Route::prefix('perpajakan')->group(function () {
        //BEBAN PPH
        Route::get('/beban-pph', [BebanPphController::class, 'index'])->name('bebanPph');
        Route::get('/spt-masa', [SptMasaController::class, 'index'])->name('sptMasa');
        Route::get('/spt-tahunan-1', [SptTahunanController::class, 'index'])->name('sptTahunan');
        Route::get('/spt-tahunan-manual', [SptTahunanManualController::class, 'index'])->name('sptTahunanManual');

        //pengaturan KKP
        Route::get('/pengaturan-kkp', [PengaturanKppController::class, 'index'])->name('pengaturanKpp');
        Route::get('/pengaturan-kkp/create', [PengaturanKppController::class, 'create'])->name('pengaturanKpp.create');
        Route::post('/pengaturan-kkp', [PengaturanKppController::class, 'store'])->name('pengaturanKpp.store');
        Route::get('/pengaturan-kkp/{pengaturanKpp}/edit', [PengaturanKppController::class, 'edit'])->name('pengaturanKpp.edit');
        Route::post('/pengaturan-kkp/update/{pengaturanKpp}', [PengaturanKppController::class, 'update'])->name('pengaturanKpp.update');
        Route::post('/pengaturan-kkp/{pengaturanKpp}', [PengaturanKppController::class, 'destroy'])->name('pengaturanKpp.destroy');

        // Master Mapping
        Route::get('/master-mapping', [MasterMappingController::class, 'index'])->name('masterMapping');
        Route::get('/master-mapping/{masterMapping}/edit', [MasterMappingController::class, 'edit'])->name('masterMapping.edit');
        Route::post('/master-mapping/update/{masterMapping}', [MasterMappingController::class, 'update'])->name('masterMapping.update');
        Route::post('/master-mapping/{masterMapping}', [MasterMappingController::class, 'destroy'])->name('masterMapping.destroy');

        // Mutasi Pajak
        Route::get('/netto-pph-mutasi-masuk', [MutasiPajakController::class, 'indexMasuk'])->name('nettoPphMutasiMasuk');
        Route::get('/netto-pph-mutasi-masuk/create', [MutasiPajakController::class, 'createMasuk'])->name('nettoPphMutasiMasuk.create');
        Route::post('/netto-pph-mutasi-masuk', [MutasiPajakController::class, 'storeMasuk'])->name('nettoPphMutasiMasuk.store');
        Route::get('/netto-pph-mutasi-masuk/{mutasiPajak}/edit', [MutasiPajakController::class, 'editMasuk'])->name('nettoPphMutasiMasuk.edit');
        Route::post('/netto-pph-mutasi-masuk/update/{mutasiPajak}', [MutasiPajakController::class, 'updateMasuk'])->name('nettoPphMutasiMasuk.update');
        Route::post('/netto-pph-mutasi-masuk/{mutasiPajak}', [MutasiPajakController::class, 'destroyMasuk'])->name('nettoPphMutasiMasuk.destroy');

        // Mutasi Keluar
        Route::get('/netto-pph-mutasi-keluar', [MutasiPajakController::class, 'indexKeluar'])->name('nettoPphMutasiKeluar');
    });

    //SPPD
    Route::prefix('sppd')->group(function () {

        // Biaya SPPD
        Route::get('/biaya-sppd', [BiayaSppdController::class, 'index'])->name('biayaSppd');
        Route::get('/biaya-sppd/create', [BiayaSppdController::class, 'create'])->name('biayaSppd.create');
        Route::post('/biaya-sppd', [BiayaSppdController::class, 'store'])->name('biayaSppd.store');
        Route::get('/biaya-sppd/{biayaSppd}/edit', [BiayaSppdController::class, 'edit'])->name('biayaSppd.edit');
        Route::post('/biaya-sppd/update/{biayaSppd}', [BiayaSppdController::class, 'update'])->name('biayaSppd.update');
        Route::post('/biaya-sppd/{biayaSppd}', [BiayaSppdController::class, 'destroy'])->name('biayaSppd.destroy');

        //master kota
        Route::get('/master-kota', [MasterKotaController::class, 'index'])->name('masterKota');
        Route::get('/master-kota/create', [MasterKotaController::class, 'create'])->name('masterKota.create');
        Route::post('/master-kota', [MasterKotaController::class, 'store'])->name('masterKota.store');
        Route::get('/master-kota/{masterKota}/edit', [MasterKotaController::class, 'edit'])->name('masterKota.edit');
        Route::post('/master-kota/update/{masterKota}', [MasterKotaController::class, 'update'])->name('masterKota.update');
        Route::post('/master-kota/{masterKota}', [MasterKotaController::class, 'destroy'])->name('masterKota.destroy');

        //bantuan mutasi
        Route::get('/bantuan-mutasi', [BantuanMutasiController::class, 'index'])->name('bantuanMutasi');
        Route::get('/bantuan-mutasi/create', [BantuanMutasiController::class, 'create'])->name('bantuanMutasi.create');
        Route::post('/bantuan-mutasi', [BantuanMutasiController::class, 'store'])->name('bantuanMutasi.store');
        Route::get('/bantuan-mutasi/{bantuanMutasi}/edit', [BantuanMutasiController::class, 'edit'])->name('bantuanMutasi.edit');
        Route::post('/bantuan-mutasi/update/{bantuanMutasi}', [BantuanMutasiController::class, 'update'])->name('bantuanMutasi.update');
        Route::post('/bantuan-mutasi/{bantuanMutasi}', [BantuanMutasiController::class, 'destroy'])->name('bantuanMutasi.destroy');

        //rincian sppd
        Route::get('/rincian-sppd', [RincianSppdController::class, 'index'])->name('rincianSppd');
        Route::get('/rincian-sppd/{rincianSppd}', [RincianSppdController::class, 'show'])->name('rincianSppd.show');
        Route::get('/rincian-sppd/create', [RincianSppdController::class, 'create'])->name('rincianSppd.create');
        Route::post('/rincian-sppd', [RincianSppdController::class, 'store'])->name('rincianSppd.store');
        Route::get('/rincian-sppd/{rincianSppd}/edit', [RincianSppdController::class, 'edit'])->name('rincianSppd.edit');
        Route::post('/rincian-sppd/update/{rincianSppd}', [RincianSppdController::class, 'update'])->name('rincianSppd.update');
        Route::post('/rincian-sppd/{rincianSppd}', [RincianSppdController::class, 'destroy'])->name('rincianSppd.destroy');

        //validasi sppd
        Route::get('/validasi-sppd', [ValidasiSppdController::class, 'index'])->name('indexSppd');

        //sppd siap bayar
        Route::get('/sppd-siap-bayar', [SppdSiapBayarController::class, 'index'])->name('sppdSiapBayar');

        //monitoring approval sppd
        Route::get('/approval/monitoring', [MonitoringApprovalController::class, 'index'])->name('monitoringApproval');

        //restitusi sppd
        Route::get('/restitusi', [RestitusiController::class, 'index'])->name('restitusi');
        Route::get('/data/restitusi', [RestitusiController::class, 'index'])->name('dataRestitusi');

        //pembayaran restitusi sppd
        Route::get('/pembayaran-restitusi', [PembayaranRestitusiController::class, 'index'])->name('pembayaranRestitusi');
        Route::get('/data/pembayaran-restitusi', [PembayaranRestitusiController::class, 'index'])->name('dataPembayaranRestitusi');

        //pembayaran sppd
        Route::get('/pembayaran-sppd', [PembayaranSppdController::class, 'index'])->name('pembayaranSppd');
    });

    // IZIN & CUTI Routes (terpisah dari payroll)
    Route::middleware(['auth'])->group(function () {
        // IZIN & CUTI
        Route::resource('izin', IzinController::class);
        Route::resource('cuti', CutiController::class);

        // File download routes
        Route::get('izin/{id}/file', [IzinController::class, 'downloadFile'])
            ->name('izin.file')->where('id', '[0-9]+');

        // Approval routes for Izin
        Route::post('izin/{id}/approve1', [IzinController::class, 'approve1'])->name('izin.approve1');
        Route::post('izin/{id}/reject1', [IzinController::class, 'reject1'])->name('izin.reject1');
        Route::post('izin/{id}/approve2', [IzinController::class, 'approve2'])->name('izin.approve2');
        Route::post('izin/{id}/reject2', [IzinController::class, 'reject2'])->name('izin.reject2');

        // Approval routes for Cuti
        Route::post('cuti/{id}/approve1', [CutiController::class, 'approve1'])->name('cuti.approve1');
        Route::post('cuti/{id}/reject1', [CutiController::class, 'reject1'])->name('cuti.reject1');
        Route::post('cuti/{id}/approve2', [CutiController::class, 'approve2'])->name('cuti.approve2');
        Route::post('cuti/{id}/reject2', [CutiController::class, 'reject2'])->name('cuti.reject2');
    });
});
