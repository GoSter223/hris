<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tantiem;
use Carbon\Carbon;

class TantiemSeeder extends Seeder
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
                for ($m = 1; $m <= 12; $m++) {
                    $bulan = str_pad($m, 2, '0', STR_PAD_LEFT);
                    $blth = $bulan . '-' . $tahun;


                    if (rand(0, 1) === 1) {
                        Tantiem::create([
                            'tahun' => (string) $tahun,
                            'blth' => $blth,
                            'nip' => $nip,
                            'nama_pegawai' => $namaPegawai[$index],
                            'jabatan' => $jabatan[array_rand($jabatan)],
                            'jumlah_tantiem' => rand(1000000, 5000000),
                            'pph21' => rand(100000, 500000),
                        ]);
                    }
                }
            }
        }
    }
}
