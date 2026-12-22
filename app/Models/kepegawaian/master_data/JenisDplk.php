<?php

namespace App\Models\kepegawaian\master_data;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisDplk extends Model
{
    use HasFactory;

    protected $table = 'm_jenis_dplk';

    protected $fillable = ['kode', 'jenis_dplk'];

    public $timestamps = false;

    public function getAllData()
    {
        return $this->orderByDesc('id')->get();
    }
}



