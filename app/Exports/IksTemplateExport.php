<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Collection;

class IksTemplateExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return new Collection([
            ['', '', '', '', '', '', '', '']
        ]);
    }

    public function headings(): array
    {
        return [
            'BLTH (MM-YYYY)',
            'Periode (Semester 1 / Semester 2)',
            'NIP',
            'Nama',
            'Dibayarkan',
            'Bank',
            'Rekening',
            'Atas Nama',
        ];
    }
}
