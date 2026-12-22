<?php

namespace Database\Seeders;

use App\Models\BiayaSppd;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class BiayaSppdSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        BiayaSppd::create([
            'periode_awal' => '2025-01-01',
            'periode_akhir' => '2025-01-31',
            'level_sppd_id' => 1,
            'konsumsi' => 100000,
            'loundry' => 50000,
            'transportasi_lokal' => 20000,
            'penginapan' => 150000,
            'lumpsum_penginapan' => 300000,
        ]);
    }
}
