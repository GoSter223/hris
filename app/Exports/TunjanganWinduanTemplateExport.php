<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Collection;

class TunjanganWinduanTemplateExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return new Collection([
            // Empty row for template structure, adjust number of empty strings based on total fields
            ['', '', '', '', '', '', '', '']
        ]);
    }

    public function headings(): array
    {
        return [
            'BLTH (MM-YYYY)',
            'Tahun', // Periode diinterpretasikan sebagai Tahun
            'NIP',
            'Nama',
            'Dibayarkan',
            'Bank',
            'Rekening',
            'Atas Nama',
        ];
    }
}
