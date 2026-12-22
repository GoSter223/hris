<?php

namespace App\Models\kepegawaian\master_data;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EESubgroup extends Model
{
    use HasFactory;

    protected $table = 'm_ee_subgroup';

    protected $fillable = ['kode_ee_subgroup', 'ee_subgroup', 'keterangan', 'kode_ee_group', 'ee_group'];

    public $timestamps = false;

    public function getAllData()
    {
        return $this->orderByDesc('id')->get();
    }
}


