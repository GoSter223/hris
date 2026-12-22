<?php

namespace Database\Seeders;

use App\Models\PengaturanKpp;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PengaturanKppSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PengaturanKpp::create([
            'nama_kpp' => 'KPP Pratama Jakarta Selatan',
            'alamat_1' => 'Jl. Jend. Sudirman No. 1',
            'alamat_2' => 'Jakarta Selatan',
            'telepon' => '021-12345678',
            'email' => 'kpp.jakarta.selatan@pajak.go.id',
            'npwp_pemotong' => '01.234.567.8-901.000',
            'nama_pemotong' => 'PT. Contoh Perusahaan',
            'npwp_pejabat' => '01.234.567.8-901.000',
            'nama_pejabat' => 'Budi Santoso',
            'jabatan_penandatangan' => 'Direktur Utama',
        ]);
    }
}
