<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BantuanMutasi extends Model
{
    use HasFactory;

    protected $table = 'bantuan_mutasi';

    protected $fillable = [
        'jarak_awal',
        'jarak_akhir',
        'status_kawin_id',
        'tarif',
        'level_1',
        'level_2',
        'level_3',
        'level_4',
        'level_5',
        'level_6',
        'level_7'
    ];

    public function statusKawin()
    {
        return $this->belongsTo(StatusKawin::class, 'status_kawin_id');
    }
}
