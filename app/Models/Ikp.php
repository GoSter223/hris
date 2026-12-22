<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ikp extends Model
{
    use HasFactory;

    protected $table = 'ikp';

    protected $fillable = [
        'blth',
        'periode',
        'nip',
        'nama_pegawai',
        'dibayarkan',
        'bank',
        'rekening',
        'atas_nama',
    ];

    protected $casts = [
        'dibayarkan' => 'decimal:2',
    ];
}
