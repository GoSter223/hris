<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Izin;
use App\Models\Cuti;
use Carbon\Carbon;

class IzinCutiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data Izin untuk Testing
        $izinData = [
            [
                'nip' => 'OPR001', // Administrator yang mengajukan
                'jenis_izin' => 'sakit',
                'tgl_awal' => Carbon::now()->addDays(1)->format('Y-m-d'),
                'tgl_akhir' => Carbon::now()->addDays(1)->format('Y-m-d'),
                'hari' => 1,
                'alasan_izin' => 'Sakit demam tinggi',
                'tgl_pengajuan' => Carbon::now(),
                'approval1' => 'ADM001', // SDM sebagai approver level 1
                'approval2' => 'USR001', // Keuangan sebagai approver level 2
                'approve1' => '0',
                'approve2' => '0',
                'eviden' => null,
            ],
            [
                'nip' => 'ADM001', // SDM yang mengajukan
                'jenis_izin' => 'keperluan_pribadi',
                'tgl_awal' => Carbon::now()->addDays(3)->format('Y-m-d'),
                'tgl_akhir' => Carbon::now()->addDays(3)->format('Y-m-d'),
                'hari' => 1,
                'alasan_izin' => 'Keperluan keluarga mendesak',
                'tgl_pengajuan' => Carbon::now(),
                'approval1' => 'OPR001', // Administrator sebagai approver level 1
                'approval2' => 'USR001', // Keuangan sebagai approver level 2
                'approve1' => '0',
                'approve2' => '0',
                'eviden' => null,
            ],
            [
                'nip' => 'USR001', // Keuangan yang mengajukan
                'jenis_izin' => 'dinas_luar',
                'tgl_awal' => Carbon::now()->addDays(5)->format('Y-m-d'),
                'tgl_akhir' => Carbon::now()->addDays(6)->format('Y-m-d'),
                'hari' => 2,
                'alasan_izin' => 'Dinas ke kantor cabang',
                'tgl_pengajuan' => Carbon::now(),
                'approval1' => 'ADM001', // SDM sebagai approver level 1
                'approval2' => 'OPR001', // Administrator sebagai approver level 2
                'approve1' => '0',
                'approve2' => '0',
                'eviden' => null,
            ],
        ];

        foreach ($izinData as $data) {
            Izin::create($data);
        }

        echo "✅ Data izin testing berhasil dibuat!\n";
    }
}
