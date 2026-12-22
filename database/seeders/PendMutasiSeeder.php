<?php

namespace Database\Seeders; 

use Illuminate\Database\Seeder;
use App\Models\PendMutasi; 

class PendMutasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $years = ['2023', '2024'];
        $nips = ['NIP001', 'NIP002', 'NIP003', 'NIP004', 'NIP005'];
        $namaPegawai = ['Budi Santoso', 'Siti Aminah', 'Joko Susilo', 'Dewi Lestari', 'Agus Salim'];

        foreach ($years as $year) {
            for ($i = 0; $i < count($nips); $i++) {
                for ($j = 0; $j < 2; $j++) {
                    $bulanAwal = str_pad(rand(1, 6), 2, '0', STR_PAD_LEFT) . '-' . $year;
                    $bulanAkhir = str_pad(rand(7, 12), 2, '0', STR_PAD_LEFT) . '-' . $year;

                    PendMutasi::create([
                        'nip' => $nips[$i],
                        'nama_pegawai' => $namaPegawai[$i],
                        'tahun' => $year,
                        'bulan_awal' => $bulanAwal,
                        'bulan_akhir' => $bulanAkhir,
                        'pendapatan_netto' => rand(5000000, 15000000),
                        'pph_terpotong' => rand(500000, 2000000),
                    ]);
                }
            }
        }
    }
}
