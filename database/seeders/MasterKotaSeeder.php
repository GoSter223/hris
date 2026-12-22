<?php

namespace Database\Seeders;

use App\Models\MasterKota;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class MasterKotaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        MasterKota::create(['nama_kota' => 'Jakarta']);
        MasterKota::create(['nama_kota' => 'Bandung']);
        MasterKota::create(['nama_kota' => 'Surabaya']);
        MasterKota::create(['nama_kota' => 'Medan']);
        MasterKota::create(['nama_kota' => 'Semarang']);
    }
}
