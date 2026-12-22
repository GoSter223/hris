<?php

namespace App\Exports\LaporanPayroll;

use App\Models\ProsesPayroll;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class PotonganHonoriumExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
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
            'Pot.Koperasi',
            'Pot.Bazis',
            'DPLK Pegawai', // Ini adalah DPLK Simponi dari tabel
            'DPLK Pribadi',
            'COP Kendaraan',
            'Iuran Peserta',
            'BRPR',
            'Sewa Mess',
            'Qurban',
            'Pot Arisan',
            'BPJS Kes (1%)', // Ini adalah Kes Pegawai Potongan
            'BPJS JHT (1%)', // Ini adalah JHT Pegawai Potongan
            'BPJS JP (2%)', // Ini adalah JP Pegawai Potongan
            'Pot.Lainnya 1', // Memisahkan pot_lainnya
            'Pot.Lainnya 2',
            'Pot.Lainnya 3',
            'Pot.Lainnya 4',
            'Total Potongan',
        ];
    }

    public function map($row): array
    {
        $this->rowNumber++;
        return [
            $this->rowNumber,
            $row->nip,
            $row->nama,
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
            (float) $row->kes_pegawai_potongan,
            (float) $row->jht_pegawai_potongan,
            (float) $row->jp_pegawai_potongan,
            (float) $row->potongan1,
            (float) $row->potongan2,
            (float) $row->potongan3,
            (float) $row->potongan4,
            (float) $row->total_potongan,
        ];
    }
}
