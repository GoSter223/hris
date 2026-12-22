<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataPegawaiHris extends Model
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

    // Relasi ke master data
    public function keteranganMutasi()
    {
        return $this->belongsTo(\App\Models\kepegawaian\master_data\KeteranganMutasi::class, 'keterangan_mutasi_id');
    }

    public function grade()
    {
        return $this->belongsTo(\App\Models\kepegawaian\master_data\Grade::class, 'grade_id');
    }

    public function titleRelation()
    {
        return $this->belongsTo(\App\Models\kepegawaian\master_data\Title::class, 'title_id');
    }

    public function gelarDepan()
    {
        return $this->belongsTo(\App\Models\kepegawaian\master_data\GelarDepan::class, 'gelar_depan_id');
    }

    public function gelarBelakang()
    {
        return $this->belongsTo(\App\Models\kepegawaian\master_data\GelarBelakang::class, 'gelar_belakang_id');
    }

    public function negaraKelahiran()
    {
        return $this->belongsTo(\App\Models\kepegawaian\master_data\Negara::class, 'negara_kelahiran_id');
    }

    public function jenisKelamin()
    {
        return $this->belongsTo(\App\Models\kepegawaian\master_data\JenisKelamin::class, 'jenis_kelamin_id');
    }

    public function agamaRelation()
    {
        return $this->belongsTo(\App\Models\kepegawaian\master_data\Agama::class, 'agama_id');
    }

    public function statusNikahRelation()
    {
        return $this->belongsTo(\App\Models\kepegawaian\master_data\StatusNikah::class, 'status_nikah_id');
    }

    public function kewarganegaraan()
    {
        return $this->belongsTo(\App\Models\kepegawaian\master_data\StatusKewarganegaraan::class, 'kewarganegaraan_id');
    }

    public function golDarah()
    {
        return $this->belongsTo(\App\Models\kepegawaian\master_data\GolDarah::class, 'gol_darah_id');
    }

    public function suku()
    {
        return $this->belongsTo(\App\Models\kepegawaian\master_data\Suku::class, 'suku_id');
    }

    public function jenisDplk()
    {
        return $this->belongsTo(\App\Models\kepegawaian\master_data\JenisDplk::class, 'jenis_dplk_id');
    }
}
