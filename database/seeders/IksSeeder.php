<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Iks;
use Carbon\Carbon;

class IksSeeder extends Seeder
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
        $semesters = ['Semester 1', 'Semester 2'];

        foreach ($nips as $index => $nip) {
            foreach ($semesters as $semester) {
                for ($i = 0; $i < 2; $i++) {
                    $year = Carbon::now()->subYears($i)->year;
                    $month = str_pad(rand(1, 12), 2, '0', STR_PAD_LEFT);
                    $blth = $month . '-' . $year;

                    Iks::create([
                        'blth' => $blth,
                        'periode' => $semester,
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
}
