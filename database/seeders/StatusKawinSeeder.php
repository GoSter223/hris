<?php

namespace Database\Seeders;

use App\Models\StatusKawin;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class StatusKawinSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        StatusKawin::create([
            'name' => 'Tidak Kawin',
            'kode' => 'TK0',
        ]);

        StatusKawin::create([
            'name' => 'Kawin',
            'kode' => 'K0',
        ]);

        StatusKawin::create([
            'name' => 'Kawin Anak 1',
            'kode' => 'K1',
        ]);

        StatusKawin::create([
            'name' => 'Kawin Anak 2',
            'kode' => 'K2',
        ]);

        StatusKawin::create([
            'name' => 'Kawin Anak 3',
            'kode' => 'K3',
        ]);

        StatusKawin::create([
            'name' => 'Duda/Janda Anak 1',
            'kode' => 'TK1',
        ]);

        StatusKawin::create([
            'name' => 'Duda/Janda Anak 2',
            'kode' => 'TK2',
        ]);

        StatusKawin::create([
            'name' => 'Duda/Janda Anak 3',
            'kode' => 'TK3',
        ]);
    }
}
