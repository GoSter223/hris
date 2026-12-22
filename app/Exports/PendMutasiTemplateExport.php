<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Collection;

class PendMutasiTemplateExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return new Collection([
            ['', '', '', '', '', '', '']
        ]);
    }

    public function headings(): array
    {
        return [
            'NIP',
            'Nama Pegawai',
            'Tahun',
            'Bulan Awal (MM-YYYY)',
            'Bulan Akhir (MM-YYYY)',
            'Pendapatan Netto',
            'PPh Terpotong',
        ];
    }
}
