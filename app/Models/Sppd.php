<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sppd extends Model
{
    use HasFactory;

    protected $table = 'sppd'; // sesuai dengan nama tabel di migrasi

    protected $fillable = [
        'data_pegawai_id',
        'kota_asal_id',
        'kota_tujuan_id',
        'nomor_sppd_unik',
        'nomor_surat',
        'maksud_perjalanan',
        'jenis_perjalanan',
        'tipe_sppd',
        'transportasi',
        'jarak_km',
        'tanggal_berangkat',
        'tanggal_kembali',
        'cost_center_code',
        'cost_center_description',
        'total_biaya',
        'total_restitusi',
        'status_pembayaran',
        'tanggal_pembayaran',
    ];

    public function pegawai()
    {
        return $this->belongsTo(DataPegawaiOrganikplnt::class, 'data_pegawai_organikplnt_id');
    }

    public function kotaAsal()
    {
        return $this->belongsTo(MasterKota::class, 'kota_asal_id');
    }

    public function kotaTujuan()
    {
        return $this->belongsTo(MasterKota::class, 'kota_tujuan_id');
    }

    public function approvals()
    {
        return $this->hasMany(SppdApproval::class, 'sppd_id');
    }

    public function rincianBiaya()
    {
        return $this->hasMany(SppdRincianBiaya::class, 'sppd_id');
    }
}
