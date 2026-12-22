<?php

namespace Database\Seeders;

use App\Models\Sppd;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SppdSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Sppd::create([
            'data_pegawai_organikplnt_id' => 1,
            'kota_asal_id' => 1,
            'kota_tujuan_id' => 2,
            'nomor_sppd_unik' => '2025000146',
            'nomor_surat' => '0146.SPPD/...',
            'maksud_perjalanan' => 'Kunjungan Dinas ke Kantor Cabang',
            'jenis_perjalanan' => 'Dalam Negeri',
            'tipe_sppd' => 'SPPD Pindah',
            'transportasi' => 'Pesawat',
            'jarak_km' => 1000,
            'tanggal_berangkat' => '2023-10-01',
            'tanggal_kembali' => '2023-10-05',
            'cost_center_code' => 'CC-001',
            'cost_center_description' => 'Cost Center 001',
            'total_biaya' => 1500000,
            'total_restitusi' => 0,
            'status_pembayaran' => 'belum_dibayar',
            'tanggal_pembayaran' => null,
        ]);
    }
};
