<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataMutasiPajakPegawai extends Model
{
    use HasFactory;

    protected $table = 'data_mutasi_pajak_pegawai';

    protected $fillable = [
        'data_pegawai_organikplnt_id',
        // 'nama_pegawai',
        'tipe_mutasi',
        'tahun',
        'periode_awal',
        'periode_akhir',
        'pendapatan_netto',
        'pph21_terbayar',
    ];

    /**
     * Atribut yang harus di-cast ke tipe data tertentu.
     *
     * @var array
     */
    protected $casts = [
        'periode_awal' => 'date',
        'periode_akhir' => 'date',
    ];

    /**
     * Mendefinisikan relasi many-to-one ke Pegawai.
     * Setiap data mutasi PASTI dimiliki oleh satu pegawai.
     */
    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'pegawai_id');
    }

    public function dataPegawai()
    {
        return $this->belongsTo(DataPegawai::class, 'data_pegawai_organikplnt_id');
    }
}
