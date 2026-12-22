<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TunjanganWinduan extends Model
{
    use HasFactory;

    protected $table = 'tunjangan_winduan';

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
