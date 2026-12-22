<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Natura;
use Carbon\Carbon;

class NaturaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $nips = ['NIP001', 'NIP002', 'NIP003', 'NIP004', 'NIP005'];
        $namaPegawai = ['Budi Santoso', 'Siti Aminah', 'Joko Susilo', 'Dewi Lestari', 'Agus Salim'];
        $jabatan = ['Staff', 'Supervisor', 'Manager', 'Analyst', 'Specialist'];

        for ($y = 0; $y < 2; $y++) { 
            $tahun = Carbon::now()->subYears($y)->year;
            foreach ($nips as $index => $nip) {
                for ($m = 1; $m <= 12; $m++) { // For each month
                    $bulan = str_pad($m, 2, '0', STR_PAD_LEFT);
                    
                    Natura::create([
                        'tahun_realisasi' => (string) $tahun,
                        'bulan_realisasi' => $bulan,
                        'nip' => $nip,
                        'nama_pegawai' => $namaPegawai[$index],
                        'jabatan' => $jabatan[array_rand($jabatan)],
                        'cop_kendaraan' => rand(0, 1) ? rand(500000, 2000000) : 0,
                        'fasilitas_hp' => rand(0, 1) ? rand(100000, 500000) : 0,
                        'reimburse_kesehatan' => rand(0, 1) ? rand(50000, 300000) : 0,
                        'asuransi_kesehatan' => rand(0, 1) ? rand(100000, 600000) : 0,
                        'sarana_kerja' => rand(0, 1) ? rand(200000, 1000000) : 0,
                        'sppd_manual' => rand(0, 1) ? rand(50000, 250000) : 0,
                        'asuransi_purna_jabatan' => rand(0, 1) ? rand(500000, 1500000) : 0,
                        'medical_check_up' => rand(0, 1) ? rand(200000, 800000) : 0,
                        'non_rutin_penyesuaian' => rand(0, 1) ? rand(100000, 500000) : 0,
                    ]);
                }
            }
        }
    }
}
