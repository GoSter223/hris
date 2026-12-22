<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pegawai extends Model
{
        use HasFactory, SoftDeletes;

        protected $table = 'pegawai';

        protected $fillable = [
                'nama',
                'nip',
                'nip',
                'nik', // Dari migrasi
                'npwp', // Dari migrasi
                'email',
                'phone',
                'phone_utama',
                'phone_cadangan_1',
                'phone_cadangan_2',
                'phone_cadangan_3',
                'phone_darurat',
                'address',
                'position', // Sesuai migrasi, bukan 'jabatan'
                'tanggal_bergabung',
                'start_date', // Dari migrasi
                'end_date',   // Dari migrasi
                'status_kepegawaian',

                // Relasi Master Data
                'keterangan_mutasi_id',
                'grade_id',
                'title_id',
                'gelar_depan_id',
                'gelar_belakang_id',

                // Data Pribadi
                'known_as',
                'tempat_lahir',
                'tanggal_lahir',
                'negara_kelahiran_id',
                'jenis_kelamin_id',
                'agama_id',
                'status_nikah_id',
                'tanggal_nikah',
                'kewarganegaraan_id',
                'gol_darah_id',
                'suku_id',

                // DPLK & BPJS
                'jenis_dplk_id',
                'id_dplk',
                'bank_dplk',
                'no_bpjs_kesehatan',
                'no_bpjs_ketenagakerjaan',

                // Bank Payroll
                'bank_payroll', // Dari migrasi, bukan 'bank' atau 'no_rekening'
                'status_integrasi',
        ];

        protected $casts = [
                'tanggal_bergabung' => 'date',
                'start_date' => 'date',
                'end_date' => 'date',
                'tanggal_lahir' => 'date',
                'tanggal_nikah' => 'date',
        ];

        public function listPajak()
        {
                return $this->hasOne(ListPajak::class, 'pegawai_id');
        }
}
