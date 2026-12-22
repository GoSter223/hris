<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MStatusNikah extends Model
{
    use HasFactory;

    protected $table = 'm_status_nikah';
    public $timestamps = false;

    protected $fillable = [
        'kode',
        'label'
    ];
}
