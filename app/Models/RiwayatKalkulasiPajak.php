<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatKalkulasiPajak extends Model
{
    use HasFactory;

    protected $table = 'riwayat_kalkulasi_pajak';

    protected $fillable = [
        // 'pegawai_id',
        'nama_pegawai',
        'kpp_id',
        'tahun_pajak',
        'bulan_pajak',
        'tipe_kalkulasi',
        'nomor_urut',
        'gaji',
        'tunjangan_pph',
        'tunjangan_lainnya',
        'honorarium',
        'benefit',
        'natura',
        'penghasilan_non_rutin',
        'rutin_bruto_bulan',
        'rutin_biaya_jabatan_bulan',
        'rutin_iuran_pensiun_bulan',
        'rutin_bruto_disetahunkan',
        'rutin_biaya_jabatan_disetahunkan',
        'rutin_iuran_pensiun_disetahunkan',
        'rutin_biaya_pengangguran_disetahunkan',
        'rutin_netto_disetahunkan',
        'total_bruto',
        'total_biaya_jabatan',
        'total_iuran_pensiun',
        'total_biaya_pengangguran',
        'total_netto',
        'netto_masa_sebelumnya',
        'netto_untuk_pkp',
        'ptkp',
        'pkp',
        'pph_setahun',
        'pph_sudah_dipotong',
        'pph_terutang_setahun',
        'pph_terutang_rutin_bulan_ini',
        'pph_terutang_non_rutin_bulan_ini',
        'pph_terutang_total_bulan_ini',
        'beban_pph',
    ];

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'pegawai_id');
    }

    /**
     * Mendefinisikan relasi many-to-one ke PengaturanKpp.
     * Setiap riwayat kalkulasi mengacu pada satu data KPP.
     */
    public function kpp()
    {
        return $this->belongsTo(PengaturanKpp::class, 'kpp_id');
    }
}
