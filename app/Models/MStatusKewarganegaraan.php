<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MStatusKewarganegaraan extends Model
{
    use HasFactory;

    protected $table = 'm_status_kewarganegaraan';
    public $timestamps = false;

    protected $fillable = [
        'kode',
        'label'
    ];
}
