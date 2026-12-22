<?php

namespace App\Models\kepegawaian\master_data;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EEGroup extends Model
{
    use HasFactory;

    protected $table = 'm_ee_group';

    protected $fillable = ['kode_ee_group', 'ee_group', 'keterangan'];

    public $timestamps = false;

    public function getAllData()
    {
        return $this->orderByDesc('id')->get();
    }
}


