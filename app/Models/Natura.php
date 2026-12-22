<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Natura extends Model
{
    use HasFactory;

    protected $table = 'natura';

    protected $fillable = [
        'tahun_realisasi',
        'bulan_realisasi',
        'nip',
        'nama_pegawai',
        'jabatan',
        'cop_kendaraan',
        'fasilitas_hp',
        'reimburse_kesehatan',
        'asuransi_kesehatan',
        'sarana_kerja',
        'sppd_manual',
        'asuransi_purna_jabatan',
        'medical_check_up',
        'non_rutin_penyesuaian',
    ];

    protected $casts = [
        'cop_kendaraan' => 'decimal:2',
        'fasilitas_hp' => 'decimal:2',
        'reimburse_kesehatan' => 'decimal:2',
        'asuransi_kesehatan' => 'decimal:2',
        'sarana_kerja' => 'decimal:2',
        'sppd_manual' => 'decimal:2',
        'asuransi_purna_jabatan' => 'decimal:2',
        'medical_check_up' => 'decimal:2',
        'non_rutin_penyesuaian' => 'decimal:2',
    ];
}
