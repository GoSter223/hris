<?php

namespace App\Exports;

use App\Models\ProsesPayroll;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ProsesPayrollExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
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
            'Tahun',
            'Bulan',
            'NIP',
            'Nama',
            'Jenis',
            'Gaji Dasar',
            'Honorium',
            'Honorer',
            'Tarif Grade P1',
            'P2-1A',
            'P2-1B',
            'T.Lokasi',
            'T.Perumahan',
            'T.Transportasi',
            'Bantuan Pulsa',
            'T. Kompetensi',
            'Tunjangan Lainnya 1', // Diperbaiki
            'Tunjangan Lainnya 2', // Diperbaiki
            'Tunjangan Lainnya 3', // Diperbaiki
            'Tunjangan Lainnya 4', // Diperbaiki
            'Total Pendapatan',
            'DPLK Persero (Benefit)',
            'DPLK Perusahaan (Benefit)',
            'JP (Perusahaan) (Benefit)',
            'JKM (Perusahaan) (Benefit)',
            'JKK (Perusahaan) (Benefit)',
            'JHT (Perusahaan) (Benefit)',
            'KES (Perusahaan) (Benefit)',
            'Total Benefit',
            'Pendapatan + Benefit',
            'Potongan Koperasi',
            'Potongan Bazis',
            'DPLK Simponi',
            'DPLK Pribadi',
            'COP Kendaraan',
            'Iuran Peserta',
            'BRPR',
            'Sewa Mess',
            'Qurban',
            'Arisan',
            'JP (Pegawai) (Potongan)',
            'JHT (Pegawai) (Potongan)',
            'KES (Pegawai) (Potongan)',
            'Potongan Lainnya 1', // Diperbaiki
            'Potongan Lainnya 2', // Diperbaiki
            'Potongan Lainnya 3', // Diperbaiki
            'Potongan Lainnya 4', // Diperbaiki
            'Total Potongan',
            'Jumlah Diterima',
            'NPWP',
            'KPP',
            'Bank',
            'Rekening',
            'Nama Payroll',
        ];
    }

    /**
     * @var ProsesPayroll $row
     */
    public function map($row): array
    {
        $this->rowNumber++;
        return [
            $this->rowNumber,
            $row->tahun,
            $row->bulan,
            $row->nip,
            $row->nama,
            $row->jenis,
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
            (float) $row->tunjangan1, // Diperbaiki
            (float) $row->tunjangan2, // Diperbaiki
            (float) $row->tunjangan3, // Diperbaiki
            (float) $row->tunjangan4, // Diperbaiki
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
            (float) $row->potongan1, // Diperbaiki
            (float) $row->potongan2, // Diperbaiki
            (float) $row->potongan3, // Diperbaiki
            (float) $row->potongan4, // Diperbaiki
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
