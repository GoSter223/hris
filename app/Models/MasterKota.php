<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterKota extends Model
{
    use HasFactory;

    protected $table = 'master_kota';
    protected $fillable = ['nama_kota'];

    public function sppdAsal()
    {
        return $this->hasMany(Sppd::class, 'kota_asal_id');
    }

    public function sppdTujuan()
    {
        return $this->hasMany(Sppd::class, 'kota_tujuan_id');
    }
}
