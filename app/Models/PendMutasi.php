<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PendMutasi extends Model
{
    use HasFactory;

    protected $table = 'pend_mutasi';

    protected $fillable = [
        'nip',
        'nama_pegawai',
        'tahun',
        'bulan_awal',
        'bulan_akhir',
        'pendapatan_netto',
        'pph_terpotong',
    ];

    protected $casts = [
        'pendapatan_netto' => 'decimal:2',
        'pph_terpotong' => 'decimal:2',
    ];
}
