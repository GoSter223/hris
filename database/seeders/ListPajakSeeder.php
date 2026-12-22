<?php

namespace Database\Seeders;

use App\Models\ListPajak;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ListPajakSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ListPajak::create([
            'data_pegawai_hris_id' => 1,
        ]);

        ListPajak::create([
            'data_pegawai_hris_id' => 2,
        ]);
    }
}
