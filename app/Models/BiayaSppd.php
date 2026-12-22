<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BiayaSppd extends Model
{
    use HasFactory;
    protected $table = 'biaya_sppd';

    protected $fillable = [
        'periode_awal',
        'periode_akhir',
        'level_sppd_id',
        'konsumsi',
        'loundry',
        'transportasi_lokal',
        'penginapan',
        'lumpsum_penginapan',
    ];

    public function levelSppd()
    {
        return $this->belongsTo(LevelSppd::class);
    }
}
