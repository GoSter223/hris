<?php

namespace Database\Seeders;

use App\Models\Sppd;
use App\Models\SppdApproval;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SppdApprovalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SppdApproval::create([
            'sppd_id' => 1,
            'approver_role' => 'MANAGER_UNIT',
            'status' => 'disetujui',
            'tanggal_aksi' => '2023-09-20',
            'user_id' => 2,
            'catatan' => 'Disetujui untuk perjalanan dinas.',
        ]);
    }
}
