<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UnitPelaksanaSeeder extends Seeder
{
    /**
     * Jalankan seeder.
     */
    public function run(): void
    {
        DB::table('unit_pelaksana')->insert([
            [
                'nama_unit_pelaksana' => 'Kantor Pusat',
                'alamat' => 'Jl. Merdeka No. 1',
                'nomor_telepon' => '021123456',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_unit_pelaksana' => 'Unit Pelaksana A',
                'alamat' => 'Jl. Unit A No. 2',
                'nomor_telepon' => '021654321',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_unit_pelaksana' => 'Unit Pelaksana B',
                'alamat' => 'Jl. Unit B No. 3',
                'nomor_telepon' => '021987654',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
