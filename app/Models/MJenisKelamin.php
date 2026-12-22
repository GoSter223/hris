<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MJenisKelamin extends Model
{
    use HasFactory;

    protected $table = 'm_jenis_kelamin';
    public $timestamps = false;

    protected $fillable = [
        'kode',
        'label'
    ];
}
