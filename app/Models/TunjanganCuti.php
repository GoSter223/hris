<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TunjanganCuti extends Model
{
    use HasFactory;

    protected $table = 'tunjangan_cuti';

    protected $fillable = [
        'blth',
        'nip',
        'nama_pegawai',
        'periode_masa_kerja',
        'sub_periode_masa_kerja_awal',
        'sub_periode_masa_kerja_akhir',
        'rupiah',
        'bank',
        'rekening',
        'atas_nama',
    ];

    protected $casts = [
        'rupiah' => 'decimal:2',
    ];
}
