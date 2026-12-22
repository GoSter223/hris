<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sppd extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'sppd1'; // sesuai dengan aplikasi lama

    protected $fillable = [
        'nip',
        'keperluan',
        'tgl_awal',
        'tgl_akhir',
        'tempat',
        'kendaraan',
        'biaya',
        'status',
    ];

    protected $casts = [
        'tgl_awal' => 'date',
        'tgl_akhir' => 'date',
    ];

    // Relationship dengan User berdasarkan NIP
    public function pegawai()
    {
        return $this->belongsTo(User::class, 'nip', 'nip');
    }

    /**
     * Method untuk mengecek konflik tanggal SPPD
     */
    public static function checkDateConflict($nip, $tgl_awal, $tgl_akhir, $excludeId = null)
    {
        $query = self::where('nip', $nip)
            ->where(function ($q) use ($tgl_awal, $tgl_akhir) {
                $q->whereBetween('tgl_awal', [$tgl_awal, $tgl_akhir])
                    ->orWhereBetween('tgl_akhir', [$tgl_awal, $tgl_akhir])
                    ->orWhere(function ($subQ) use ($tgl_awal, $tgl_akhir) {
                        $subQ->where('tgl_awal', '<=', $tgl_awal)
                            ->where('tgl_akhir', '>=', $tgl_akhir);
                    });
            });

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->first(); // return data SPPD yang conflict
    }
}
