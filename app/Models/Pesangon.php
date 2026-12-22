<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesangon extends Model
{
    use HasFactory;

    protected $table = 'pesangon';

    protected $fillable = [
        'blth',
        'nip',
        'nama_pegawai',
        'rupiah',
        'bank',
        'rekening',
        'atas_nama',
    ];

    protected $casts = [
        'rupiah' => 'decimal:2',
    ];
}
