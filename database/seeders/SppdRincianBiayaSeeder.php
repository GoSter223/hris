<?php

namespace Database\Seeders;

use App\Models\SppdRincianBiaya;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SppdRincianBiayaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SppdRincianBiaya::create([
            'sppd_id' => 1,
            'keterangan' => 'Uang Harian',
            'jumlah' => 500000,
        ]);
    }
}
