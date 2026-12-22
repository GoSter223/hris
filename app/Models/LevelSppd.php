<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LevelSppd extends Model
{
    use HasFactory;

    protected $table = 'level_sppd';

    protected $fillable = [
        'name',
    ];

    public function biayaSppd()
    {
        return $this->hasMany(BiayaSppd::class);
    }
}
