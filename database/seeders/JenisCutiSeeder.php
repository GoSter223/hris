<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\JenisCuti;

class JenisCutiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jenisCuti = [
            [
                'kd_cuti' => 'CT001',
                'nama_cuti' => 'Cuti Tahunan',
                'deskripsi' => 'Cuti tahunan untuk karyawan tetap, maksimal 12 hari per tahun',
                'max_hari' => 12,
                'is_active' => true,
            ],
            [
                'kd_cuti' => 'CT002',
                'nama_cuti' => 'Cuti Sakit',
                'deskripsi' => 'Cuti sakit dengan surat keterangan dokter',
                'max_hari' => null, // unlimited
                'is_active' => true,
            ],
            [
                'kd_cuti' => 'CT003',
                'nama_cuti' => 'Cuti Melahirkan',
                'deskripsi' => 'Cuti melahirkan untuk karyawan wanita, maksimal 3 bulan',
                'max_hari' => 90,
                'is_active' => true,
            ],
            [
                'kd_cuti' => 'CT004',
                'nama_cuti' => 'Cuti Haid',
                'deskripsi' => 'Cuti haid untuk karyawan wanita, maksimal 2 hari per bulan',
                'max_hari' => 2,
                'is_active' => true,
            ],
            [
                'kd_cuti' => 'CT005',
                'nama_cuti' => 'Cuti Menikah',
                'deskripsi' => 'Cuti pernikahan untuk karyawan, maksimal 3 hari',
                'max_hari' => 3,
                'is_active' => true,
            ],
            [
                'kd_cuti' => 'CT006',
                'nama_cuti' => 'Cuti Kematian Keluarga',
                'deskripsi' => 'Cuti duka cita untuk kematian keluarga dekat, maksimal 3 hari',
                'max_hari' => 3,
                'is_active' => true,
            ],
            [
                'kd_cuti' => 'CT007',
                'nama_cuti' => 'Cuti Khitan/Baptis Anak',
                'deskripsi' => 'Cuti untuk acara khitan/baptis anak, maksimal 2 hari',
                'max_hari' => 2,
                'is_active' => true,
            ],
            [
                'kd_cuti' => 'CT008',
                'nama_cuti' => 'Cuti Besar',
                'deskripsi' => 'Cuti besar setelah bekerja 6 tahun berturut-turut',
                'max_hari' => null,
                'is_active' => true,
            ],
        ];

        foreach ($jenisCuti as $jenis) {
            JenisCuti::updateOrCreate(
                ['kd_cuti' => $jenis['kd_cuti']], // condition
                $jenis // data to update or create
            );
        }
    }
}
