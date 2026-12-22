<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize; // Untuk otomatis mengatur lebar kolom
use Maatwebsite\Excel\Concerns\WithEvents; // Untuk menambahkan validasi dropdown
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use Illuminate\Support\Collection;

class DataPegawaiTemplateExport implements FromCollection, WithHeadings, ShouldAutoSize, WithEvents
{
    protected $jenisPegawaiOptions;
    protected $jenisMutasiOptions;
    protected $aksesDeviceOptions;
    protected $penempatanOptions;
    protected $pendidikanOptions;

    public function __construct(
        array $jenisPegawaiOptions,
        array $jenisMutasiOptions,
        array $aksesDeviceOptions,
        array $penempatanOptions,
        array $pendidikanOptions
    ) {
        $this->jenisPegawaiOptions = $jenisPegawaiOptions;
        $this->jenisMutasiOptions = $jenisMutasiOptions;
        $this->aksesDeviceOptions = $aksesDeviceOptions;
        $this->penempatanOptions = $penempatanOptions;
        $this->pendidikanOptions = $pendidikanOptions;
    }

    public function collection()
    {
        // Contoh baris data untuk template
        return new Collection([
            [
                'CONTOH001', 'Nama Pegawai Contoh', 'ORGANIK', 'Pegawai Baru', 'Android',
                'Jakarta', '1990-01-01', 'Staff Marketing', 'KANTOR PUSAT', 'Grade 7',
                'S-1', 'Manajemen', 'BCA', '1234567890', 'Nama Atas Rekening',
                '2020-01-15', '2020-07-15', '2021-01-15', 'Project A', 'email1@example.com', 'email2@example.com'
            ]
        ]);
    }

    public function headings(): array
    {
        return [
            'nip',
            'Nama Pegawai',
            'Jenis Pegawai', // Header yang lebih ringkas
            'Jenis Mutasi',  // Header yang lebih ringkas
            'Akses Device',  // Header yang lebih ringkas
            'Tempat Lahir',
            'Tanggal Lahir (YYYY-MM-DD)', // Instruksi format tanggal
            'Jabatan',
            'Penempatan',    // Header yang lebih ringkas
            'Grade',
            'Pendidikan',    // Header yang lebih ringkas
            'Jurusan',
            'Bank',
            'No Rekening',
            'Atas Nama',
            'Tgl.Masuk (YYYY-MM-DD)',
            'Tgl.Capeg (YYYY-MM-DD)',
            'Tgl.Pegawai (YYYY-MM-DD)',
            'Project',
            'Email 1',
            'Email 2',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $lastRow = $sheet->getHighestRow();

                // Kolom untuk Jenis Pegawai (Kolom C)
                $this->applyDropdownValidation($sheet, 'C', 2, $lastRow + 100, $this->jenisPegawaiOptions); // Tambah 100 baris ke bawah
                // Kolom untuk Jenis Mutasi (Kolom D)
                $this->applyDropdownValidation($sheet, 'D', 2, $lastRow + 100, $this->jenisMutasiOptions);
                // Kolom untuk Akses Device (Kolom E)
                $this->applyDropdownValidation($sheet, 'E', 2, $lastRow + 100, $this->aksesDeviceOptions);
                // Kolom untuk Penempatan (Kolom J)
                $this->applyDropdownValidation($sheet, 'J', 2, $lastRow + 100, $this->penempatanOptions);
                // Kolom untuk Pendidikan (Kolom L)
                $this->applyDropdownValidation($sheet, 'L', 2, $lastRow + 100, $this->pendidikanOptions);

                // Styling untuk Header
                $sheet->getStyle('A1:' . $sheet->getHighestColumn() . '1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                    ],
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => [
                            'argb' => 'FFA0A0A0', // Warna abu-abu
                        ],
                    ],
                ]);
            },
        ];
    }

    protected function applyDropdownValidation($sheet, $column, $startRow, $endRow, array $options)
    {
        $validation = $sheet->getCell($column . $startRow)->getDataValidation();
        $validation->setType(DataValidation::TYPE_LIST);
        $validation->setErrorStyle(DataValidation::STYLE_INFORMATION);
        $validation->setAllowBlank(true);
        $validation->setShowInputMessage(true);
        $validation->setShowErrorMessage(true);
        $validation->setShowDropDown(true);
        $validation->setErrorTitle('Input Error');
        $validation->setError('Nilai tidak ada dalam daftar.');
        $validation->setPromptTitle('Pilih dari Daftar');
        $validation->setPrompt('Silakan pilih nilai dari daftar dropdown yang tersedia.');
        // Membuat string options yang dipisahkan koma
        $validation->setFormula1('"' . implode(',', $options) . '"');

        // Apply validation to a range of cells
        for ($i = $startRow; $i <= $endRow; $i++) {
            $sheet->setDataValidation($column . $i, clone $validation);
        }
    }
}
