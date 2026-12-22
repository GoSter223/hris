<?php

namespace App\Models\kepegawaian;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PosManagement extends Model
{
    use HasFactory;

    protected $table = 'pos_management';

    protected $fillable = [
        'kode_posisi','nama_posisi','status','start_date','end_date','nip','job_key','job_level','ftk','posisi_kunci_id','kode_posisi_atasan_langsung','nama_posisi_atasan_langsung'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];
}


