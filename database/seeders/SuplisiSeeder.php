<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Suplisi;

class SuplisiSeeder extends Seeder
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
        $years = ['2023', '2024'];

        foreach ($years as $year) {
            foreach ($nips as $index => $nip) {
                for ($month = 1; $month <= 12; $month++) {

                    if (rand(0, 1) === 0) {
                        $bulan = str_pad($month, 2, '0', STR_PAD_LEFT) . '-' . $year;

                        Suplisi::create([
                            'nip' => $nip,
                            'nama_pegawai' => $namaPegawai[$index],
                            'bulan' => $bulan,
                            'gaji' => rand(1000000, 5000000),
                            'p2_1a' => rand(100000, 500000),
                            'p2_1b' => rand(100000, 500000),
                            'tunjangan_lokasi' => rand(50000, 200000),
                            'tunjangan_perumahan' => rand(50000, 200000),
                            'tunjangan_transportasi' => rand(50000, 200000),
                            'bantuan_pulsa' => rand(20000, 100000),
                            'cuti' => rand(0, 100000),
                            'thr' => rand(0, 500000),
                            'iks' => rand(0, 200000),
                            'ikp' => rand(0, 200000),
                            'winduan' => rand(0, 300000),
                            'honorarium_eo' => rand(0, 1500000),
                            'total' => rand(5000000, 8000000),
                        ]);
                    }
                }
            }
        }
    }
}
