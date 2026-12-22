<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MasterGaji;
use App\Models\DataPegawai;
use Illuminate\Support\Str;

class MasterGajiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $pegawai = DataPegawai::all();

        if ($pegawai->isEmpty()) {
            $this->command->info('Tidak ada data di tabel data_pegawai_hris. Silakan jalankan DataPegawaiSeeder terlebih dahulu.');
            return;
        }

        foreach ($pegawai as $p) {
            // Cek apakah pegawai ini sudah memiliki master gaji
            if (!MasterGaji::where('data_pegawai_hris_id', $p->id)->exists()) {
                MasterGaji::create([
                    'data_pegawai_hris_id' => $p->id,
                    'gaji_dasar' => rand(3000000, 7000000),
                    'honorium' => rand(500000, 1500000),
                    'honorer' => rand(100000, 500000),
                    'tarif_grade_p1' => rand(50000, 200000),
                    't_posisi_p2_1a' => rand(100000, 300000),
                    't_posisi_p2_1b' => rand(100000, 300000),
                    't_lokasi' => rand(50000, 150000),
                    't_perumahan' => rand(75000, 200000),
                    't_transportasi' => rand(50000, 150000),
                    't_komunikasi' => rand(25000, 75000),
                    'dplk_dibayar_perusahaan' => rand(200000, 500000),
                    'tunjangan_lainnya1_uraian' => 'Tunjangan Transport',
                    'tunjangan_lainnya1_rupiah' => rand(100000, 300000),
                    'tunjangan_lainnya2_uraian' => 'Tunjangan Makan',
                    'tunjangan_lainnya2_rupiah' => rand(50000, 150000),
                    'tunjangan_lainnya3_uraian' => null,
                    'tunjangan_lainnya3_rupiah' => null,
                    'tunjangan_lainnya4_uraian' => null,
                    'tunjangan_lainnya4_rupiah' => null,
                    'jp_perusahaan_persen' => rand(1, 5) + (rand(0, 99) / 100),
                    'jp_perusahaan_rupiah' => rand(100000, 300000),
                    'jkm_perusahaan_persen' => rand(1, 3) + (rand(0, 99) / 100),
                    'jkm_perusahaan_rupiah' => rand(50000, 150000),
                    'jkk_perusahaan_persen' => rand(1, 2) + (rand(0, 99) / 100),
                    'jkk_perusahaan_rupiah' => rand(25000, 75000),
                    'jht_perusahaan_persen' => rand(1, 6) + (rand(0, 99) / 100),
                    'jht_perusahaan_rupiah' => rand(150000, 400000),
                    'bpjs_kes_perusahaan_persen' => rand(1, 3) + (rand(0, 99) / 100),
                    'jp_pegawai_persen' => rand(1, 4) + (rand(0, 99) / 100),
                    'jp_pegawai_rupiah' => rand(50000, 150000),
                    'jht_pegawai_persen' => rand(1, 3) + (rand(0, 99) / 100),
                    'jht_pegawai_rupiah' => rand(75000, 200000),
                    'bpjs_kes_pegawai_persen' => rand(1, 2) + (rand(0, 99) / 100),
                    'potongan_koperasi' => rand(0, 100000),
                    'potongan_bazis' => rand(0, 50000),
                    'dplk_persero' => rand(0, 100000),
                    'dplk_dibayar_pegawai_persen' => rand(0, 5) + (rand(0, 99) / 100),
                    'pot_dplk_pribadi' => rand(0, 75000),
                    'cop_kendaraan' => rand(0, 200000),
                    'iuran_peserta' => rand(0, 50000),
                    'potongan_brpr' => rand(0, 30000),
                    'sewa_mess' => rand(0, 100000),
                    'potongan_qurban' => rand(0, 25000),
                    'potongan_arisan' => rand(0, 10000),
                    'pot_lainnya1_uraian' => 'Pot. Listrik',
                    'pot_lainnya1_rupiah' => rand(0, 50000),
                    'pot_lainnya2_uraian' => 'Pot. Air',
                    'pot_lainnya2_rupiah' => rand(0, 30000),
                    'pot_lainnya3_uraian' => null,
                    'pot_lainnya3_rupiah' => null,
                    'pot_lainnya4_uraian' => null,
                    'pot_lainnya4_rupiah' => null,
                ]);
            }
        }
    }
}
