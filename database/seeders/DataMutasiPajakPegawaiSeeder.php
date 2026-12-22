<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DataMutasiPajakPegawai;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DataMutasiPajakPegawaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DataMutasiPajakPegawai::create([
            'data_pegawai_hris_id' => 1,
            // 'nama_pegawai' => 'Jane Doe', // Contoh nama pegawai
            'tipe_mutasi' => 'MASUK',
            'tahun' => 2025,
            'periode_awal' => '2025-01-01',
            'periode_akhir' => '2025-12-31',
            'pendapatan_netto' => 10000000,
            'pph21_terbayar' => 1000000,
        ]);
    }
}
