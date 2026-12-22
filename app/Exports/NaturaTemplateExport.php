<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Collection;

class NaturaTemplateExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return new Collection([
            [
                '', '', '', '', '', 
                0, 0, 0, 0, 0, 0, 0, 0, 0 
            ]
        ]);
    }

    public function headings(): array
    {
        return [
            'BLTH (Tahun YYYY)',
            'Bulan (MM)',
            'NIP',
            'Nama Pegawai',
            'Jabatan',
            'COP Kendaraan',
            'Fasilitas HP',
            'Reimburse Kesehatan',
            'Asuransi Kesehatan',
            'Sarana Kerja',
            'SPPD Manual',
            'Asuransi Purna Jabatan',
            'Medical Check Up',
            'Non Rutin Penyesuaian',
        ];
    }
}
