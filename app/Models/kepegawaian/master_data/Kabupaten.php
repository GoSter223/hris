<?php

namespace App\Models\kepegawaian\master_data;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kabupaten extends Model
{
    use HasFactory;

    protected $table = 'm_kabupaten';

    protected $fillable = ['id_kabupaten', 'id_provinsi', 'nama_kabupaten'];

    public $timestamps = false;

    public function getAllData()
    {
        return $this->orderByDesc('id')->get();
    }
}


