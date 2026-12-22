<?php

namespace App\Models\kepegawaian\master_data;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Suku extends Model
{
    use HasFactory;

    protected $table = 'm_suku';

    protected $fillable = ['label'];

    public $timestamps = false;

    public function getAllData()
    {
        return $this->orderByDesc('id')->get();
    }
}



