<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisCuti extends Model
{
    use HasFactory;

    protected $table = 'jenis_cuti';

    protected $fillable = [
        'kd_cuti',
        'nama_cuti',
        'deskripsi',
        'max_hari',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relationship dengan cuti
    public function cuti()
    {
        return $this->hasMany(Cuti::class, 'jenis_cuti', 'kd_cuti');
    }

    // Scope untuk jenis cuti aktif
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
