<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterMappingAkun extends Model
{
    use HasFactory;

    protected $table = 'master_mapping_akun';

    protected $fillable = [
        'kolom',
        'kode_akun',
        'uraian',
        'item_no',
    ];
}
