<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tantiem extends Model
{
    use HasFactory;

    protected $table = 'tantiem';

    protected $fillable = [
        'tahun',
        'blth',
        'nip',
        'nama_pegawai',
        'jabatan',
        'jumlah_tantiem',
        'pph21',
    ];

    protected $casts = [
        'jumlah_tantiem' => 'decimal:2',
        'pph21' => 'decimal:2',
    ];
}
