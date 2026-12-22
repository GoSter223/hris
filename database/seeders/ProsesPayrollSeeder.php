<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProsesPayroll;

class ProsesPayrollSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $months = ['01', '02', '03', '04', '05', '06', '07', '08', '09', '10', '11', '12'];
        $years = ['2023', '2024'];

        foreach ($years as $year) {
            foreach ($months as $month) {
                for ($i = 1; $i <= 10; $i++) { 
                    $baseSalary = rand(4000000, 8000000);
                    $totalTunjangan = rand(500000, 2000000); 
                    $totalBenefit = rand(300000, 1000000);
                    $totalPotongan = rand(100000, 500000);
                    $totalPendapatan = $baseSalary + $totalTunjangan;
                    $pendapatanPlusBenefit = $totalPendapatan + $totalBenefit;
                    $jumlahDiterima = $pendapatanPlusBenefit - $totalPotongan;

                    ProsesPayroll::create([
                        'tahun' => $year,
                        'bulan' => $month,
                        'slip_gaji_path' => 'payslips/' . $year . '/' . $month . '/slip_gaji_NIP' . str_pad($i, 4, '0', STR_PAD_LEFT) . '.pdf',
                        'nip' => 'NIP' . str_pad($i, 4, '0', STR_PAD_LEFT),
                        'nama' => 'Karyawan ' . chr(64 + $i),
                        'jenis' => $i % 2 == 0 ? 'Tetap' : 'Kontrak',
                        'gaji_dasar' => $baseSalary,
                        'honorium' => rand(100000, 500000),
                        'honorer' => rand(50000, 200000),
                        'tarif_grade_p1' => rand(25000, 100000),
                        'p2_1a' => rand(100000, 300000),
                        'p2_1b' => rand(50000, 200000),
                        't_lokasi' => rand(20000, 80000),
                        't_perumahan' => rand(30000, 120000),
                        't_transportasi' => rand(40000, 150000),
                        'bantuan_pulsa' => rand(10000, 50000),
                        't_kompetensi' => rand(50000, 200000),

                        'tunjangan1' => rand(100000, 300000), 
                        'tunjangan2' => rand(50000, 150000), 
                        'tunjangan3' => $i % 3 == 0 ? rand(80000, 250000) : null, 
                        'tunjangan4' => null, 

                        'total_pendapatan' => $totalPendapatan,

                        'dplk_persero_benefit' => rand(100000, 300000),
                        'dplk_perusahaan_benefit' => rand(50000, 200000),
                        'jp_perusahaan_benefit' => rand(20000, 100000),
                        'jkm_perusahaan_benefit' => rand(10000, 50000),
                        'jkk_perusahaan_benefit' => rand(5000, 20000),
                        'jht_perusahaan_benefit' => rand(80000, 250000),
                        'kes_perusahaan_benefit' => rand(30000, 120000),
                        'total_benefit' => $totalBenefit,
                        'pendapatan_plus_benefit' => $pendapatanPlusBenefit,

                        'potongan_koperasi' => rand(0, 50000),
                        'potongan_bazis' => rand(0, 20000),
                        'dplk_simponi' => rand(0, 30000),
                        'dplk_pribadi' => rand(0, 40000),
                        'cop_kendaraan' => rand(0, 100000),
                        'iuran_peserta' => rand(0, 15000),
                        'brpr' => rand(0, 10000),
                        'sewa_mess' => rand(0, 60000),
                        'qurban' => rand(0, 20000),
                        'arisan' => rand(0, 10000),
                        'jp_pegawai_potongan' => rand(10000, 50000),
                        'jht_pegawai_potongan' => rand(20000, 80000),
                        'kes_pegawai_potongan' => rand(15000, 60000),

                        'potongan1' => rand(0, 25000), 
                        'potongan2' => rand(0, 15000), 
                        'potongan3' => null, 
                        'potongan4' => null, 

                        'total_potongan' => $totalPotongan,
                        'jumlah_diterima' => $jumlahDiterima,
                        'npwp' => 'NPWP' . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT),
                        'kpp' => 'KPP' . rand(1, 10),
                        'bank' => $i % 3 == 0 ? 'Mandiri' : ($i % 3 == 1 ? 'BCA' : 'BNI'),
                        'rekening' => 'REK' . str_pad(rand(1, 999999), 6, '0', STR_PAD_LEFT),
                        'nama_payroll' => 'Karyawan ' . chr(64 + $i),
                    ]);
                }
            }
        }
    }
}
