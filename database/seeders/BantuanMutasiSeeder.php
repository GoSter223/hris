<?php

namespace Database\Seeders;

use App\Models\BantuanMutasi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class BantuanMutasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        BantuanMutasi::create([
            'jarak_awal' => '0',
            'jarak_akhir' => '10',
            'status_kawin_id' => 1,
            'tarif' => 10000,
            'level_1' => 10000,
            'level_2' => 20000,
            'level_3' => 30000,
            'level_4' => 40000,
            'level_5' => 50000,
            'level_6' => 60000,
            'level_7' => 70000,
        ]);
    }
}
