<?php

namespace App\Exports;

use App\Models\MasterGaji;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MasterGajiExport implements FromCollection, WithHeadings, WithMapping
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        // Pastikan relasi dataPegawai dimuat
        return $this->data->load('dataPegawai');
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        // Definisikan header kolom untuk file Excel
        return [
            'No',
            'nip',
            'Nama Pegawai',
            'Gaji Pokok',
            'Gaji Dasar',
            'Honorium',
            'Honorer',
            'Tarif Grade (P1)',
            'T. Posisi (P2-1A)',
            'T. Posisi (P2-1B)',
            'T. Lokasi',
            'T. Perumahan',
            'T. Transportasi',
            'T. Komunikasi',
            'DPLK Dibayar (Perusahaan)',
            'Tunjangan Lainnya (1) Uraian',
            'Tunjangan Lainnya (1) Rupiah',
            'Tunjangan Lainnya (2) Uraian',
            'Tunjangan Lainnya (2) Rupiah',
            'Tunjangan Lainnya (3) Uraian',
            'Tunjangan Lainnya (3) Rupiah',
            'Tunjangan Lainnya (4) Uraian',
            'Tunjangan Lainnya (4) Rupiah',
            'JP (Perusahaan) %',
            'JP (Perusahaan) Rupiah',
            'JKM (Perusahaan) %',
            'JKM (Perusahaan) Rupiah',
            'JKK (Perusahaan) %',
            'JKK (Perusahaan) Rupiah',
            'JHT (Perusahaan) %',
            'JHT (Perusahaan) Rupiah',
            'BPJS Kes (%) (Perusahaan)',
            'JP (Pegawai) %',
            'JP (Pegawai) Rupiah',
            'JHT (Pegawai) %',
            'JHT (Pegawai) Rupiah',
            'BPJS Kes (%) (Pegawai)',
            'Potongan Koperasi',
            'Potongan Bazis',
            'DPLK Persero',
            'DPLK Dibayar Pegawai (%)',
            'Pot. DPLK Pribadi',
            'COP Kendaraan',
            'Iuran Peserta',
            'Potongan BRPR',
            'Sewa Mess',
            'Potongan Qurban',
            'Potongan Arisan',
            'Pot. Lainnya (1) Uraian',
            'Pot. Lainnya (1) Rupiah',
            'Pot. Lainnya (2) Uraian',
            'Pot. Lainnya (2) Rupiah',
            'Pot. Lainnya (3) Uraian',
            'Pot. Lainnya (3) Rupiah',
            'Pot. Lainnya (4) Uraian',
            'Pot. Lainnya (4) Rupiah',
        ];
    }

    /**
     * @var MasterGaji $masterGaji
     */
    public function map($masterGaji): array
    {
        // Sesuaikan mapping data ke kolom Excel
        return [
            $masterGaji->id, // Atau $loop->iteration jika ingin nomor urut
            $masterGaji->dataPegawai->nip ?? 'N/A',
            $masterGaji->dataPegawai->nama_pegawai ?? 'N/A',
            $masterGaji->gaji_pokok,
            $masterGaji->gaji_dasar,
            $masterGaji->honorium,
            $masterGaji->honorer,
            $masterGaji->tarif_grade_p1,
            $masterGaji->t_posisi_p2_1a,
            $masterGaji->t_posisi_p2_1b,
            $masterGaji->t_lokasi,
            $masterGaji->t_perumahan,
            $masterGaji->t_transportasi,
            $masterGaji->t_komunikasi,
            $masterGaji->dplk_dibayar_perusahaan,
            $masterGaji->tunjangan_lainnya1_uraian,
            $masterGaji->tunjangan_lainnya1_rupiah,
            $masterGaji->tunjangan_lainnya2_uraian,
            $masterGaji->tunjangan_lainnya2_rupiah,
            $masterGaji->tunjangan_lainnya3_uraian,
            $masterGaji->tunjangan_lainnya3_rupiah,
            $masterGaji->tunjangan_lainnya4_uraian,
            $masterGaji->tunjangan_lainnya4_rupiah,
            $masterGaji->jp_perusahaan_persen,
            $masterGaji->jp_perusahaan_rupiah,
            $masterGaji->jkm_perusahaan_persen,
            $masterGaji->jkm_perusahaan_rupiah,
            $masterGaji->jkk_perusahaan_persen,
            $masterGaji->jkk_perusahaan_rupiah,
            $masterGaji->jht_perusahaan_persen,
            $masterGaji->jht_perusahaan_rupiah,
            $masterGaji->bpjs_kes_perusahaan_persen,
            $masterGaji->jp_pegawai_persen,
            $masterGaji->jp_pegawai_rupiah,
            $masterGaji->jht_pegawai_persen,
            $masterGaji->jht_pegawai_rupiah,
            $masterGaji->bpjs_kes_pegawai_persen,
            $masterGaji->potongan_koperasi,
            $masterGaji->potongan_bazis,
            $masterGaji->dplk_persero,
            $masterGaji->dplk_dibayar_pegawai_persen,
            $masterGaji->pot_dplk_pribadi,
            $masterGaji->cop_kendaraan,
            $masterGaji->iuran_peserta,
            $masterGaji->potongan_brpr,
            $masterGaji->sewa_mess,
            $masterGaji->potongan_qurban,
            $masterGaji->potongan_arisan,
            $masterGaji->pot_lainnya1_uraian,
            $masterGaji->pot_lainnya1_rupiah,
            $masterGaji->pot_lainnya2_uraian,
            $masterGaji->pot_lainnya2_rupiah,
            $masterGaji->pot_lainnya3_uraian,
            $masterGaji->pot_lainnya3_rupiah,
            $masterGaji->pot_lainnya4_uraian,
            $masterGaji->pot_lainnya4_rupiah,
        ];
    }
}
