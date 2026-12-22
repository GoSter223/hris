<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DataPegawaiOrganikplnt extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'data_pegawai_organikplnt';

    protected $fillable = [
        'kd_unit_pelaksana', 'nip', 'nama_pegawai', 'jenis_pegawai', 'jenis_mutasi',
        'akses_device', 'tempat_lahir', 'tanggal_lahir', 'jabatan', 'penempatan',
        'grade', 'pendidikan', 'jurusan', 'bank', 'no_rekening', 'atas_nama',
        'tgl_masuk', 'tgl_capeg', 'tgl_pegawai', 'project', 'email1', 'email2',
        'niplama', 'no_sk', 'jenis_kelamin', 'alamat', 'alamat_domisili',
        'divisi', 'bidang', 'sub_bidang', 'region', 'unit', 'skala_grade',
        'nik', 'no_kk', 'status', 'telepon', 'tgl_awal_pkwt', 'tgl_akhir_pkwt',
        'tgl_awal_pkwtt', 'tgl_awal_tugaskarya', 'tgl_akhir_tugaskarya',
        'agama', 'gol_darah', 'npwp', 'kpp', 'nama_bank2', 'no_rekening2',
        'nama_rekening2', 'ibu_kandung', 'baju', 'celana', 'sepatu',
        'no_bpjs_kes', 'tgl_bpjs_kes', 'va_bpjs_kes', 'no_bpjs_tk',
        'tgl_bpjs_tk', 'va_bpjs_tk', 'no_inhealth', 'tgl_inhealth',
        'nama_bankdplk', 'no_rekeningdplk', 'no_cifdplk', 'aktif',
        'tgl_berhenti', 'keterangan', 'password', 'atasan_langsung',
        'atasan_atasan_langsung', 'level_sppd', 'akses', 'kode_device',
        'userid', 'welcome', 'foto', 'approval_sdm', 'approval_pembayaran',
        'approval_konsumsi', 'approval_keluhan', 'kasir', 'ttd',
        'kd_project_sap', 'active_session_id', 'session_time',
        'validasi_device', 'validasi_password'
    ];

    protected $dates = [
        'tanggal_lahir', 'tgl_masuk', 'tgl_capeg', 'tgl_pegawai', 'deleted_at'
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tgl_masuk' => 'date',
        'tgl_capeg' => 'date',
        'tgl_pegawai' => 'date',
    ];
}
