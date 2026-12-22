<?php

namespace App\Models\kepegawaian\master_data;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlasanBerhenti extends Model
{
    use HasFactory;

    protected $table = 'm_alasan_berhenti';

    protected $fillable = ['kode', 'name'];

    public $timestamps = false;

    public function getAllData()
    {
        return $this->orderByDesc('id')->get();
    }
}


