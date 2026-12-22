<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SppdApproval extends Model
{
    use HasFactory;

    protected $table = 'sppd_approval';

    protected $fillable = [
        'sppd_id',
        'approver_role',
        'status',
        'tanggal_aksi',
        'user_id',
        'catatan',
    ];

    public function sppd()
    {
        return $this->belongsTo(Sppd::class, 'sppd_id');
    }
}
