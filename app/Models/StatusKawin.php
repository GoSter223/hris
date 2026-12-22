<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StatusKawin extends Model
{
    use HasFactory;

    protected $table = 'status_kawin';

    protected $fillable = [
        'name',
        'kode',
    ];

    public function bantuanMutasi()
    {
        return $this->hasMany(BantuanMutasi::class, 'status_kawin_id');
    }
}
