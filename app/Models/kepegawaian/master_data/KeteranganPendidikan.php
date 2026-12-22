<?php

namespace App\Models\kepegawaian\master_data;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KeteranganPendidikan extends Model
{
    use HasFactory;

    protected $table = 'm_keterangan_pendidikan';

    protected $fillable = ['kode', 'label'];

    public $timestamps = false;

    public function getAllData()
    {
        return $this->orderByDesc('id')->get();
    }
}



