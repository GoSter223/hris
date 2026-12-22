<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ListPajak extends Model
{
    use HasFactory;

    protected $table = 'list_pajak';

    protected $fillable = [
        'data_pegawai_organikplnt_id',
    ];

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'pegawai_id');
    }

    public function dataPegawai()
    {
        return $this->belongsTo(DataPegawai::class, 'data_pegawai_organikplnt_id');
    }
}
