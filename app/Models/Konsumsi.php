<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Konsumsi extends Model
{
    use HasFactory;

    protected $table = 'konsumsi';

    protected $fillable = [
        'pengajuan',
        'pemesan',
        'jenis_acara',
        'uraian_acara',
        'rincian_makanan',
        'rincian_minuman',
        'tanggal_acara',
        'approval1',
        'approval2',
        'approval3',
    ];
}