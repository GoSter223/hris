<?php

namespace Database\Seeders;

use App\Models\LevelSppd;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class LevelSppdSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        LevelSppd::create([
            'name' => 'Direksi',
        ]);

        LevelSppd::create([
            'name' => 'Manajemen Atas / Fungsional I',
        ]);

        LevelSppd::create([
            'name' => 'Manajemen Menengah / Fungsional II',
        ]);

        LevelSppd::create([
            'name' => 'Manajemen Dasar / Fungsional III',
        ]);

        LevelSppd::create([
            'name' => 'Superior Atas / Fungsional IV',
        ]);

        LevelSppd::create([
            'name' => 'Superior Dasar / Fungsional V',
        ]);

        LevelSppd::create([
            'name' => 'Fungsional VI',
        ]);
    }
}
