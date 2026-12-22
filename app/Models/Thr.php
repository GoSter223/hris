<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Thr extends Model
{
    use HasFactory;

    protected $table = 'thr';

    protected $fillable = [
        'blth',
        'nip',
        'nama_pegawai',
        'jenis_thr',
        'agama',
        'koef',
        'p1',
        'thr_amount',
        'bulan_awal',
        'bulan_akhir',
        'jumlah_bulan',
        'bank',
        'rekening',
        'atas_nama',
    ];

    protected $casts = [
        'koef' => 'decimal:2',
        'p1' => 'decimal:2',
        'thr_amount' => 'decimal:2',
        'jumlah_bulan' => 'integer',
        'jenis_thr' => 'integer',
    ];
}
