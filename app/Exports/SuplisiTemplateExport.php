<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Collection;

class SuplisiTemplateExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return new Collection([
            ['', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''] // Empty row for template structure
        ]);
    }

    public function headings(): array
    {
        return [
            'NIP',
            'Nama Pegawai',
            'Bulan (MM-YYYY)',
            'Gaji',
            'P2-1A',
            'P2-1B',
            'Tunjangan Lokasi',
            'Tunjangan Perumahan',
            'Tunjangan Transportasi',
            'Bantuan Pulsa',
            'Cuti',
            'THR',
            'IKS',
            'IKP',
            'Winduan',
            'Honorarium EO',
            'Total',
        ];
    }
}
