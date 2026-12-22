<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnitPelaksana extends Model
{
    use HasFactory;

    protected $table = 'unit_pelaksana';
    protected $primaryKey = 'id_unit_pelaksana';
    protected $fillable = [
        'nama_unit_pelaksana',
        'alamat',
        'nomor_telepon',
    ];

    protected $casts = [];
    public function getAllData()
    {
        return $this->latest()->get();
    }
}
