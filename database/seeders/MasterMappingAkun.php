<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MasterMappingAkun;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class MasterMappingAkunSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        MasterMappingAkun::create([
            'kolom' => 'Aset',
            'kode_akun' => '1-1001',
            'uraian' => 'Pendapatan',
            'item_no' => 1,
        ]);

        MasterMappingAkun::create([
            'kolom' => 'Aset',
            'kode_akun' => '1-1002',
            'uraian' => 'Beban',
            'item_no' => 2,
        ]);

        MasterMappingAkun::create([
            'kolom' => 'Aset',
            'kode_akun' => '1-1003',
            'uraian' => 'Piutang',
            'item_no' => 3,
        ]);
    }
}
