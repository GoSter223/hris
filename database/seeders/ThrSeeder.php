<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Thr;
use Carbon\Carbon;

class ThrSeeder extends Seeder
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
        $agamas = ['Islam', 'Kristen', 'Hindu', 'Buddha', 'Katolik'];
        $thrTypes = [1, 2, 3, 4];

        foreach ($nips as $index => $nip) {
            foreach ($thrTypes as $type) {

                for ($i = 0; $i < 2; $i++) {
                    $year = Carbon::now()->subYears($i)->year;
                    $month = str_pad(rand(1, 12), 2, '0', STR_PAD_LEFT);
                    $blth = $month . '-' . $year;


                    $koef = round(rand(50, 100) / 100, 2);
                    $p1 = rand(1000000, 5000000);
                    $thrAmount = $p1 * $koef;
                    $jumlahBulan = rand(1, 12);

                    Thr::create([
                        'blth' => $blth,
                        'nip' => $nip,
                        'nama_pegawai' => $namaPegawai[$index],
                        'jenis_thr' => $type,
                        'agama' => $agamas[array_rand($agamas)],
                        'koef' => $koef,
                        'p1' => $p1,
                        'thr_amount' => $thrAmount,
                        'bulan_awal' => '01-' . $year,
                        'bulan_akhir' => '12-' . $year,
                        'jumlah_bulan' => $jumlahBulan,
                        'bank' => 'Bank ABC',
                        'rekening' => '123456789' . rand(0, 9),
                        'atas_nama' => $namaPegawai[$index],
                    ]);
                }
            }
        }
    }
}
