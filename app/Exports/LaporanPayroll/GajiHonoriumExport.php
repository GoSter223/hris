<?php

namespace App\Exports\LaporanPayroll;

use App\Models\ProsesPayroll;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class GajiHonoriumExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $data;
    private $rowNumber = 0; // Untuk kolom "No"

    public function __construct(Collection $data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'No',
            'NIP',
            'Nama',
            'Gaji Dasar',
            'Honorarium',
            'Honorer',
            'Tarif Grade (P1)',
            'P2-1A',
            'P2-1B',
            'Tunj.Lokasi',
            'Tunj.Perumahan',
            'Tunj.Transportasi',
            'Bantuan Pulsa',
            'Tunj.Kompetensi',
            // 'Lembur', // Tidak ada field Lembur di table proses_payroll
            'Tunjangan Lain 1', // Memisahkan tunjangan lainnya
            'Tunjangan Lain 2',
            'Tunjangan Lain 3',
            'Tunjangan Lain 4',
            'Total Pendapatan',
            'DPLK Persero',
            'DPLK Simponi Perusahaan', // Ini adalah dplk_perusahaan_benefit
            'JP', // Perusahaan
            'JKM', // Perusahaan
            'JKK', // Perusahaan
            'JHT', // Perusahaan
            'KES', // Perusahaan
            'Total Benefit', // Renamed from "Benefit" for clarity based on previous discussion
            'Pendapatan+Benefit',
            'Pot.Koperasi',
            'Pot.Bazis',
            'Pot DPLK Simponi',
            'Pot DPLK Pribadi',
            'COP Kendaraan',
            'Iuran Peserta',
            'BRPR',
            'Sewa Mess',
            'Pot.Qurban',
            'Pot.Arisan',
            'Pot.JP', // Pegawai
            'Pot.JHT', // Pegawai
            'Pot.Kes', // Pegawai
            'Potongan Lain 1', // Memisahkan potongan lainnya
            'Potongan Lain 2',
            'Potongan Lain 3',
            'Potongan Lain 4',
            'Total Potongan',
            'Dibayarkan', // Ini adalah Jumlah diterima
            'NPWP',
            'KPP',
            'Bank',
            'Rekening',
            'Atas Nama', // Ini adalah Nama Payroll
        ];
    }

    public function map($row): array
    {
        $this->rowNumber++;
        return [
            $this->rowNumber,
            $row->nip,
            $row->nama,
            (float) $row->gaji_dasar,
            (float) $row->honorium,
            (float) $row->honorer,
            (float) $row->tarif_grade_p1,
            (float) $row->p2_1a,
            (float) $row->p2_1b,
            (float) $row->t_lokasi,
            (float) $row->t_perumahan,
            (float) $row->t_transportasi,
            (float) $row->bantuan_pulsa,
            (float) $row->t_kompetensi,
            // $row->lembur, // Dihapus karena tidak ada di DB
            (float) $row->tunjangan1,
            (float) $row->tunjangan2,
            (float) $row->tunjangan3,
            (float) $row->tunjangan4,
            (float) $row->total_pendapatan,
            (float) $row->dplk_persero_benefit,
            (float) $row->dplk_perusahaan_benefit,
            (float) $row->jp_perusahaan_benefit,
            (float) $row->jkm_perusahaan_benefit,
            (float) $row->jkk_perusahaan_benefit,
            (float) $row->jht_perusahaan_benefit,
            (float) $row->kes_perusahaan_benefit,
            (float) $row->total_benefit,
            (float) $row->pendapatan_plus_benefit,
            (float) $row->potongan_koperasi,
            (float) $row->potongan_bazis,
            (float) $row->dplk_simponi,
            (float) $row->dplk_pribadi,
            (float) $row->cop_kendaraan,
            (float) $row->iuran_peserta,
            (float) $row->brpr,
            (float) $row->sewa_mess,
            (float) $row->qurban,
            (float) $row->arisan,
            (float) $row->jp_pegawai_potongan,
            (float) $row->jht_pegawai_potongan,
            (float) $row->kes_pegawai_potongan,
            (float) $row->potongan1,
            (float) $row->potongan2,
            (float) $row->potongan3,
            (float) $row->potongan4,
            (float) $row->total_potongan,
            (float) $row->jumlah_diterima,
            $row->npwp,
            $row->kpp,
            $row->bank,
            $row->rekening,
            $row->nama_payroll,
        ];
    }
}
