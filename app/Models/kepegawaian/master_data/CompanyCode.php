<?php

namespace App\Models\kepegawaian\master_data;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyCode extends Model
{
    use HasFactory;

    protected $table = 'm_company_code';

    protected $fillable = ['kode', 'label'];

    public $timestamps = false;

    public function getAllData()
    {
        return $this->orderByDesc('id')->get();
    }
}


