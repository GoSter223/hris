<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Suplisi extends Model
{
    use HasFactory;

    protected $table = 'suplisi';

    protected $fillable = [
        'nip',
        'nama_pegawai',
        'bulan',
        'gaji',
        'p2_1a',
        'p2_1b',
        'tunjangan_lokasi',
        'tunjangan_perumahan',
        'tunjangan_transportasi',
        'bantuan_pulsa',
        'cuti',
        'thr',
        'iks',
        'ikp',
        'winduan',
        'honorarium_eo',
        'total',
    ];

    protected $casts = [
        'gaji' => 'decimal:2',
        'p2_1a' => 'decimal:2',
        'p2_1b' => 'decimal:2',
        'tunjangan_lokasi' => 'decimal:2',
        'tunjangan_perumahan' => 'decimal:2',
        'tunjangan_transportasi' => 'decimal:2',
        'bantuan_pulsa' => 'decimal:2',
        'cuti' => 'decimal:2',
        'thr' => 'decimal:2',
        'iks' => 'decimal:2',
        'ikp' => 'decimal:2',
        'winduan' => 'decimal:2',
        'honorarium_eo' => 'decimal:2',
        'total' => 'decimal:2',
    ];
}
