<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengaturanKpp extends Model
{
    use HasFactory;

    protected $table = 'pengaturan_kpp';

    protected $fillable = [
        'nama_kpp',
        'alamat_1',
        'alamat_2',
        'telepon',
        'email',
        'npwp_pemotong',
        'nama_pemotong',
        'npwp_pejabat',
        'nama_pejabat',
        'jabatan_penandatangan',
    ];

    public function riwayatKalkulasiPajak()
    {
        return $this->hasMany(RiwayatKalkulasiPajak::class, 'kpp_id');
    }
}
