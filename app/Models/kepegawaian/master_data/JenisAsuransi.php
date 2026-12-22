<?php

namespace App\Models\kepegawaian\master_data;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisAsuransi extends Model
{
    use HasFactory;

    protected $table = 'm_jenis_asuransi';

    protected $fillable = ['kode', 'name'];

    public $timestamps = false;

    public function getAllData()
    {
        return $this->orderByDesc('id')->get();
    }
}


