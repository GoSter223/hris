<?php
/*
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MAgama;
use App\Models\MJenisKelamin;
use App\Models\MStatusNikah;
use App\Models\MStatusKewarganegaraan;

class MasterDataSeeder extends Seeder
{
    public function run()
    {
        // Data Agama
        $agamas = [
            ['id' => 1, 'id_agama' => 'ISL', 'label' => 'Islam'],
            ['id' => 2, 'id_agama' => 'KRS', 'label' => 'Kristen'],
            ['id' => 3, 'id_agama' => 'KTL', 'label' => 'Katolik'],
            ['id' => 4, 'id_agama' => 'HND', 'label' => 'Hindu'],
            ['id' => 5, 'id_agama' => 'BUD', 'label' => 'Buddha'],
            ['id' => 6, 'id_agama' => 'KHU', 'label' => 'Konghucu'],
            ['id' => 7, 'id_agama' => 'LLN', 'label' => 'Lain-lain'],
        ];

        foreach ($agamas as $agama) {
            MAgama::updateOrCreate(
                ['id' => $agama['id']],
                $agama
            );
        }

        // Data Jenis Kelamin
        $jenisKelamins = [
            ['id' => 1, 'kode' => 'JK1', 'label' => 'Laki-laki'],
            ['id' => 2, 'kode' => 'JK2', 'label' => 'Perempuan'],
        ];

        foreach ($jenisKelamins as $jk) {
            MJenisKelamin::updateOrCreate(
                ['id' => $jk['id']],
                $jk
            );
        }

        // Data Status Nikah
        $statusNikahs = [
            ['id' => 1, 'kode' => 'SN1', 'label' => 'Lajang'],
            ['id' => 2, 'kode' => 'SN2', 'label' => 'Kawin'],
            ['id' => 3, 'kode' => 'SN3', 'label' => 'DD/JND'],
            ['id' => 4, 'kode' => 'SN4', 'label' => 'PTS HUB'],
            ['id' => 5, 'kode' => 'SN5', 'label' => 'LAIN'],
        ];

        foreach ($statusNikahs as $sn) {
            MStatusNikah::updateOrCreate(
                ['id' => $sn['id']],
                $sn
            );
        }

        // Data Status Kewarganegaraan
        $kewarganegaraans = [
            ['id' => 1, 'kode' => 'SK1', 'label' => 'WNI'],
            ['id' => 2, 'kode' => 'SK2', 'label' => 'WNA'],
        ];

        foreach ($kewarganegaraans as $kw) {
            MStatusKewarganegaraan::updateOrCreate(
                ['id' => $kw['id']],
                $kw
            );
        }
    }
}
