<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Izin extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'izin';

    protected $fillable = [
        'nip',
        'jenis_izin',
        'tgl_pengajuan',
        'tgl_awal',
        'tgl_akhir',
        'hari',
        'alasan_izin',
        'eviden',
        'approval1',
        'approve1',
        'tgl_approve1',
        'alasan_reject1',
        'approval2',
        'approve2',
        'tgl_approve2',
        'alasan_reject2',
    ];

    protected $casts = [
        'tgl_pengajuan' => 'date',
        'tgl_awal' => 'date',
        'tgl_akhir' => 'date',
        'tgl_approve1' => 'date',
        'tgl_approve2' => 'date',
    ];

    // Relationship dengan User berdasarkan NIP
    public function pegawai()
    {
        return $this->belongsTo(User::class, 'nip', 'nip');
    }

    // Relationship dengan approver 1
    public function approver1()
    {
        return $this->belongsTo(User::class, 'approval1', 'nip');
    }

    // Relationship dengan approver 2
    public function approver2()
    {
        return $this->belongsTo(User::class, 'approval2', 'nip');
    }

    // Scope untuk filter berdasarkan status approval
    public function scopePending($query)
    {
        return $query->where('approve1', '0')->where('approve2', '0');
    }

    public function scopeApproved($query)
    {
        return $query->where('approve1', '2')->where('approve2', '2');
    }

    public function scopeRejected($query)
    {
        return $query->where(function($q) {
            $q->where('approve1', '1')->orWhere('approve2', '1');
        });
    }

    // Accessor untuk status keseluruhan
    public function getStatusAttribute()
    {
        if ($this->approve1 == '1' || $this->approve2 == '1') {
            return 'rejected';
        }
        if ($this->approve1 == '2' && $this->approve2 == '2') {
            return 'approved';
        }
        if ($this->approve1 == '2' && $this->approve2 == '0') {
            return 'partial_approved';
        }
        return 'pending';
    }
}
