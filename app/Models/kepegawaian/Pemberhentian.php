<?php

namespace App\Models\kepegawaian;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemberhentian extends Model
{
    use HasFactory;

    protected $table = 'pemberhentian';

    protected $fillable = [
        'nip','nama','person_grade','phdp_terakhir','agama_id','jenis_kelamin_id','nik',
        'jenis_dplk_id','no_peserta','tgl_lahir','tgl_masuk','tgl_capeg','tgl_tetap',
        'tgl_berhenti','tahun_pemberhentian','alasan_berhenti_id'
    ];

    protected $casts = [
        'tgl_lahir' => 'date',
        'tgl_masuk' => 'date',
        'tgl_capeg' => 'date',
        'tgl_tetap' => 'date',
        'tgl_berhenti' => 'date',
    ];
}


