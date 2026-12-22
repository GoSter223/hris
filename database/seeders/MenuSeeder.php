<?php

namespace Database\Seeders;


use App\Models\Menu;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use function Ramsey\Uuid\v1;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // DASHBOARD
         Menu::create([
            'group_name' => 'DASHBOARD',
            'menu_name' => 'Berdasarkan Unit',
            'menu_slug' => 'berdasarkan-unit',
        ]);
         Menu::create([
            'group_name' => 'DASHBOARD',
            'menu_name' => 'Status Kepegawaian',
            'menu_slug' => 'status-kepegawaian',
        ]);
         Menu::create([
            'group_name' => 'DASHBOARD',
            'menu_name' => 'Jenis Jabatan',
            'menu_slug' => 'jenis-jabatan',
        ]);
         Menu::create([
            'group_name' => 'DASHBOARD',
            'menu_name' => 'Jenis Kelamin',
            'menu_slug' => 'jenis-kelamin',
        ]);
         Menu::create([
            'group_name' => 'DASHBOARD',
            'menu_name' => 'Jenjang Jabatan',
            'menu_slug' => 'jenjang-jabatan',
        ]);
         Menu::create([
            'group_name' => 'DASHBOARD',
            'menu_name' => 'pendidikan',
            'menu_slug' => 'pendidikan',
        ]);
        
        // KEPEGAWAIAN
        Menu::create([
            'group_name' => 'KEPEGAWAIAN',
            'menu_name' => 'Personal Data',
            'menu_slug' => 'personal-data',
        ]);
        Menu::create([
            'group_name' => 'KEPEGAWAIAN',
            'menu_name' => 'Pengangkatan',
            'menu_slug' => 'pengangkatan',
        ]);
        Menu::create([
            'group_name' => 'KEPEGAWAIAN',
            'menu_name' => 'Pemberhentian',
            'menu_slug' => 'pemberhentian',
        ]);
        Menu::create([
            'group_name' => 'KEPEGAWAIAN',
            'menu_name' => 'Pos. Management',
            'menu_slug' => 'pos-management',
        ]);
        Menu::create([
            'group_name' => 'KEPEGAWAIAN',
            'menu_name' => 'Data Master',
            'menu_slug' => 'data-master',
        ]);
        // HXMS-API
        Menu::create([
            'group_name' => 'HXMS-API',
            'menu_name' => 'Rest API',
            'menu_slug' => 'rest-api',
        ]);
        Menu::create([
            'group_name' => 'HXMS-API',
            'menu_name' => 'Export-CSV',
            'menu_slug' => 'export-csv',
        ]);
        // PEGAWAI
        Menu::create([
            'group_name' => 'PEGAWAI',
            'menu_name' => 'Data Pegawai',
            'menu_slug' => 'data-pegawai',
        ]);
         Menu::create([
            'group_name' => 'PEGAWAI',
            'menu_name' => 'Pegawai Non Aktif',
            'menu_slug' => 'pegawai-non-aktif',
        ]);
         Menu::create([
            'group_name' => 'PEGAWAI',
            'menu_name' => 'Restore Pegawai',
            'menu_slug' => 'restore-pegawai',
        ]);
         Menu::create([
            'group_name' => 'PEGAWAI',
            'menu_name' => 'Pengaturan Email & Telepon',
            'menu_slug' => 'pengaturan-email-telepon',
        ]);

        //SPPD
        $menus = [
            // SPPD
            ['SPPD', 'Rincian SPPD', 'rincian-sppd'],
            ['SPPD', 'Validasi SPPD', 'validasi-sppd'],
            ['SPPD', 'Restitusi', 'restitusi'],
            ['SPPD', 'Pembayaran SPPD', 'pembayaran-sppd'],
            ['SPPD', 'Pembayaran Restitusi', 'pembayaran-restitusi'],
            ['SPPD', 'Monitoring Approval', 'monitoring-approval'],
            ['SPPD', 'Biaya SPPD', 'biaya-sppd'],
            ['SPPD', 'Bantuan Mutasi', 'bantuan-mutasi'],
            ['SPPD', 'Master Kota', 'master-kota'],

            // ABSENSI - Monitoring
            ['ABSENSI', 'Absensi Harian', 'absensi-harian'],
            ['ABSENSI', 'Rekap Absensi', 'rekap-absensi'],
            ['ABSENSI', 'Monitoring SPPD', 'monitoring-sppd'],
            ['ABSENSI', 'Monitoring Cuti', 'monitoring-cuti'],
            ['ABSENSI', 'Monitoring Izin', 'monitoring-izin'],

            // ABSENSI - Setting
            ['ABSENSI', 'Pengaturan Absensi', 'pengaturan-absensi'],
            ['ABSENSI', 'Libur Nasional', 'libur-nasional'],

            // CUTI / IZIN
            ['CUTI / IZIN', 'Rincian Cuti', 'rincian-cuti'],
            ['CUTI / IZIN', 'Sisa Cuti Tahunan', 'sisa-cuti-tahunan'],
            ['CUTI / IZIN', 'Rincian Izin', 'rincian-izin'],
            ['CUTI / IZIN', 'Rekapitulasi Izin', 'rekapitulasi-izin'],

            // Konsumsi
            ['Konsumsi', 'Pengajuan Konsumsi', 'pengajuan-konsumsi'],

            // Payroll - Payroll
            ['PAYROLL', 'Master Gaji', 'master-gaji'],
            ['PAYROLL', 'Proses Payroll', 'proses-payroll'],
            ['PAYROLL', 'Laporan Payroll', 'laporan-payroll'],
            ['PAYROLL', 'Lock Payroll', 'lock-payroll'],

            // Payroll - Non Rutin
            ['PAYROLL', 'Pend. Mutasi', 'pend-mutasi'],
            ['PAYROLL', 'Suplisi', 'suplisi'],
            ['PAYROLL', 'THR', 'thr'],
            ['PAYROLL', 'Tunj. Cuti', 'tunj-cuti'],
            ['PAYROLL', 'IKS', 'iks'],
            ['PAYROLL', 'IKP', 'ikp'],
            ['PAYROLL', 'Tunj. Winduan', 'tunj-winduan'],
            ['PAYROLL', 'Natura', 'natura'],
            ['PAYROLL', 'Pesangon', 'pesangon'],
            ['PAYROLL', 'Tantiem', 'tantiem'],

            // Payroll - Penghasilan
            ['PAYROLL', 'Kartu', 'kartu'],
            ['PAYROLL', 'Rekap', 'rekap'],

            // Perpajakan
            ['Perpajakan', 'Beban PPH', 'beban-pph'],
            ['Perpajakan', 'SPT Masa', 'spt-masa'],
            ['Perpajakan', 'SPT Tahunan', 'spt-tahunan'],
            ['Perpajakan', 'SPT Tahunan Manual', 'spt-tahunan-manual'],
            ['Perpajakan', 'Kartu Penghasilan', 'kartu-penghasilan'],
            ['Perpajakan', 'Pengaturan KPP', 'pengaturan-kpp'],
            ['Perpajakan', 'Master Mapping', 'master-mapping'],
            ['Perpajakan', 'Mapping Pajak', 'mapping-pajak'],
            ['Perpajakan', 'List Pajak Tanpa PTKP', 'list-pajak-tanpa-ptkp'],
            ['Perpajakan', 'Netto & PPH Mutasi Masuk', 'netto-pph-mutasi-masuk'],
            ['Perpajakan', 'Netto & PPh Mutasi Keluar', 'netto-pph-mutasi-keluar'],

            // SAP-API
            ['SAP-API', 'Lumpsum SPPD', 'lumpsum-sppd'],
            ['SAP-API', 'Restitusi SPPD', 'restitusi-sppd'],
            ['SAP-API', 'Payroll', 'payroll'],
        ];

        foreach ($menus as $menu) {
            Menu::create([
                'group_name' => $menu[0],
                'menu_name' => $menu[1],
                'menu_slug' => $menu[2],
            ]);
        }
        
    }
}
