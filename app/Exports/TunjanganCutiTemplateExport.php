<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Collection;

class TunjanganCutiTemplateExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return new Collection([
            // Empty row for template structure, adjust number of empty strings based on total fields
            ['', '', '', '', '', '', '', '', '', '']
        ]);
    }

    public function headings(): array
    {
        return [
            'BLTH (MM-YYYY)',
            'NIP',
            'Nama',
            'Periode Masa Kerja',
            'Sub Periode Masa Kerja Awal (MM-YYYY)',
            'Sub Periode Masa Kerja Akhir (MM-YYYY)',
            'Rupiah',
            'Bank',
            'Rekening',
            'Atas Nama',
        ];
    }
}
