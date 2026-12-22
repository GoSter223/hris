<?php

namespace App\Models\kepegawaian\master_data;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisKeluarga extends Model
{
    use HasFactory;

    protected $table = 'm_jenis_keluarga';

    protected $fillable = ['id_jenis_keluarga', 'label'];

    public $timestamps = false;

    public function getAllData()
    {
        return $this->orderByDesc('id')->get();
    }
}



