<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pesangon;
use Carbon\Carbon;

class PesangonSeeder extends Seeder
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
        $banks = ['BCA', 'Mandiri', 'BNI', 'BRI', 'CIMB Niaga'];

        for ($y = 0; $y < 2; $y++) { 
            $tahun = Carbon::now()->subYears($y)->year;
            foreach ($nips as $index => $nip) {
                for ($m = 1; $m <= 12; $m++) { // For each month
                    $bulan = str_pad($m, 2, '0', STR_PAD_LEFT);
                    $blth = $bulan . '-' . $tahun;

                    if (rand(0, 1) === 1) { 
                        Pesangon::create([
                            'blth' => $blth,
                            'nip' => $nip,
                            'nama_pegawai' => $namaPegawai[$index],
                            'rupiah' => rand(5000000, 20000000),
                            'bank' => $banks[array_rand($banks)],
                            'rekening' => '123456789' . rand(0, 9),
                            'atas_nama' => $namaPegawai[$index],
                        ]);
                    }
                }
            }
        }
    }
}
