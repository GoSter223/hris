<?php

namespace Database\Seeders;

use App\Models\RiwayatKalkulasiPajak;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RiwayatKalkulasiPajakSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        RiwayatKalkulasiPajak::create([
            // 'pegawai_id' => 1,
            'nama_pegawai' => 'John Doe', // Contoh nama pegawai
            'kpp_id' => 1,
            'tahun_pajak' => 2025,
            'bulan_pajak' => 7, // Juli
            'tipe_kalkulasi' => 'BEBAN_PPH',
            'nomor_urut' => 1,

            // Komponen Gaji (contoh angka)
            'gaji' => 10000000,
            'tunjangan_pph' => 0,
            'tunjangan_lainnya' => 2000000,
            'honorarium' => 0,
            'benefit' => 500000,
            'natura' => 0,
            'penghasilan_non_rutin' => 1500000,

            // Kalkulasi (contoh angka berdasarkan komponen di atas)
            'rutin_bruto_bulan' => 12500000,
            'rutin_biaya_jabatan_bulan' => 500000, // Max 500rb/bulan
            'rutin_iuran_pensiun_bulan' => 250000,
            'rutin_bruto_disetahunkan' => 150000000, // 12.5jt * 12
            'rutin_biaya_jabatan_disetahunkan' => 6000000, // 500rb * 12
            'rutin_iuran_pensiun_disetahunkan' => 3000000,
            'rutin_biaya_pengangguran_disetahunkan' => 0,
            'rutin_netto_disetahunkan' => 141000000,

            'total_bruto' => 151500000, // Bruto setahun + non rutin
            'total_biaya_jabatan' => 6000000,
            'total_iuran_pensiun' => 3000000,
            'total_biaya_pengangguran' => 0,
            'total_netto' => 142500000,

            'netto_masa_sebelumnya' => 0,
            'netto_untuk_pkp' => 142500000,
            'ptkp' => 54000000, // Asumsi TK/0
            'pkp' => 88500000, // 142.5jt - 54jt

            'pph_setahun' => 8275000, // 5% * 60jt + 15% * 28.5jt
            'pph_sudah_dipotong' => 3000000, // Asumsi sudah dipotong sebelumnya
            'pph_terutang_setahun' => 5275000,

            'pph_terutang_rutin_bulan_ini' => 689583, // pph setahun / 12
            'pph_terutang_non_rutin_bulan_ini' => 0,
            'pph_terutang_total_bulan_ini' => 689583,
            'beban_pph' => 689583,
        ]);
    }
}
