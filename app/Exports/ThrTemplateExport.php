<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Collection;

class ThrTemplateExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return new Collection([
            ['', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '']
        ]);
    }

    public function headings(): array
    {
        return [
            'BLTH (MM-YYYY)',
            'NIP',
            'Nama',
            'Jenis THR (1=IDUL FITRI, 2=NATAL, 3=NYEPI, 4=WAISAK)',
            'Agama',
            'Koef',
            'P1',
            'THR',
            'Bulan Awal (MM-YYYY)',
            'Bulan Akhir (MM-YYYY)',
            'Jumlah Bulan',
            'Bank',
            'Rekening',
            'Atas Nama',
        ];
    }
}
