<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Collection;

class IkpTemplateExport implements FromCollection, WithHeadings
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
            'Tahun',
            'NIP',
            'Nama',
            'Dibayarkan',
            'Bank',
            'Rekening',
            'Atas Nama',
        ];
    }
}
