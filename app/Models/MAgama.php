<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MAgama extends Model
{
    use HasFactory;

    protected $table = 'm_agama';
    public $timestamps = false;

    protected $fillable = [
        'id_agama',
        'label'
    ];
}
