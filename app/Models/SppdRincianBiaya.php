<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SppdRincianBiaya extends Model
{
    use HasFactory;

    protected $table = 'sppd_rincian_biaya';

    protected $fillable = [
        'sppd_id',
        'keterangan',
        'jumlah',
    ];

    public function sppd()
    {
        return $this->belongsTo(Sppd::class, 'sppd_id');
    }
}
