<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Jalankan seeder.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Administrator HRIS',
            'nip' => 'OPR001',
            'username' => 'administrator',
            'password' => Hash::make('123'),
            'email' => 'admin@example.com',
            'phone' => '081234567890',
            'address' => 'Jl. Administrator No. 1',
            'role' => 'administrator',
            'position' => 'Admin Administrator',
            'kd_unit_pelaksana' => 1, // Kantor Pusat
        ]);

        User::create([
            'name' => 'Keuangan HRIS',
            'nip' => 'USR001',
            'username' => 'keuangan',
            'password' => Hash::make('123'),
            'email' => 'keuangan@example.com',
            'phone' => '087654321098',
            'address' => 'Jl. Keuangan No. 1',
            'role' => 'keuangan',
            'position' => 'Karyawan',
            'kd_unit_pelaksana' => 2, // Unit Pelaksana A
        ]);

        User::create([
            'name' => 'SDM HRIS',
            'nip' => 'ADM001',
            'username' => 'sdm',
            'password' => Hash::make('123'),
            'email' => 'sdm@example.com',
            'phone' => '081122334455',
            'address' => 'Jl. Admin No. 1',
            'role' => 'sdm',
            'position' => 'VP SDM',
            'kd_unit_pelaksana' => 3, // Unit Pelaksana B
        ]);
    }
}
