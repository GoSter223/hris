<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataPegawai extends Model
{
    use HasFactory;

    protected $table = 'data_pegawai_hris';

    protected $fillable = [
        'nip',
        'start_date',
        'end_date',
        'tgl_masuk',
        'tgl_capeg',
        'tgl_tetap',
        'title',
        'nama_lengkap',
        'gelar_depan',
        'gelar_belakang',
        'know_as',
        'tempat_lahir',
        'tgl_lahir',
        'kode_negara',
        'jenis_kelamin',
        'id_agama',
        'status_nikah',
        'tgl_nikah',
        'status_warganegara',
        'gol_darah',
        'suku',
        'telepon_utama',
        'telepon_cadangan1',
        'telepon_cadangan2',
        'telepon_cadangan3',
        'telepon_darurat',
        'jenis_dplk',
        'id_dplk',
        'bank_dplk',
        'no_bpjs_kes',
        'no_bpjs_tk',
        'bank_payroll',
        'an_payroll',
        'no_rek_payroll',
        'status_integrasi',
        'status_edit',
        'tgl_edit',
        'user_edit',
        'remarks',
        'alasan_nonaktif',
        'alamat'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'tgl_lahir' => 'date',
        'tgl_masuk' => 'date',
        'tgl_capeg' => 'date',
        'tgl_tetap' => 'date',
        'tgl_nikah' => 'date',
        'tgl_edit' => 'datetime',
    ];

    public function listPajak()
    {
        return $this->hasOne(ListPajak::class, 'pegawai_id');
    }

    public function mutasiPajak()
    {
        return $this->hasMany(DataMutasiPajakPegawai::class, 'data_pegawai_organikplnt_id');
    }

    public function sppd()
    {
        return $this->hasMany(Sppd::class, 'data_pegawai_id');
    }
}
