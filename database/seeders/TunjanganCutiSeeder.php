<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TunjanganCuti;
use Carbon\Carbon; 

class TunjanganCutiSeeder extends Seeder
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
        $periodeMasaKerjaOptions = ['2022-2023', '2023-2024', '2024-2025'];

        foreach ($nips as $index => $nip) {
            foreach ($periodeMasaKerjaOptions as $periode) {
                
                for ($i = 0; $i < 1; $i++) { 
                    $year = Carbon::now()->year;
                    $month = str_pad(rand(1, 12), 2, '0', STR_PAD_LEFT);
                    $blth = $month . '-' . $year;

                    $startYear = (int) substr($periode, 0, 4);
                    $endYear = (int) substr($periode, 5, 4);

                    $subPeriodeAwal = '01-' . $startYear;
                    $subPeriodeAkhir = '12-' . $endYear;

                    TunjanganCuti::create([
                        'blth' => $blth,
                        'nip' => $nip,
                        'nama_pegawai' => $namaPegawai[$index],
                        'periode_masa_kerja' => $periode,
                        'sub_periode_masa_kerja_awal' => $subPeriodeAwal,
                        'sub_periode_masa_kerja_akhir' => $subPeriodeAkhir,
                        'rupiah' => rand(500000, 2000000),
                        'bank' => 'Bank ABC',
                        'rekening' => '987654321' . rand(0, 9),
                        'atas_nama' => $namaPegawai[$index],
                    ]);
                }
            }
        }
    }
}
