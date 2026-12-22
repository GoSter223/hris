<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TunjanganWinduan;
use Carbon\Carbon;

class TunjanganWinduanSeeder extends Seeder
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

        foreach ($nips as $index => $nip) {

            for ($i = 0; $i < 2; $i++) {
                $year = Carbon::now()->subYears($i)->year;
                $month = str_pad(rand(1, 12), 2, '0', STR_PAD_LEFT);
                $blth = $month . '-' . $year;

                TunjanganWinduan::create([
                    'blth' => $blth,
                    'periode' => (string) $year,
                    'nip' => $nip,
                    'nama_pegawai' => $namaPegawai[$index],
                    'dibayarkan' => rand(1000000, 3000000),
                    'bank' => 'Bank ABC',
                    'rekening' => '1122334455' . rand(0, 9),
                    'atas_nama' => $namaPegawai[$index],
                ]);
            }
        }
    }
}
