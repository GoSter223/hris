<?php

namespace App\Imports;

use App\Models\Thr;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithUpserts;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Database\Eloquent\Model as EloquentModel;

class ThrImport implements ToModel, WithHeadingRow, WithUpserts, WithValidation
{
    /**
     * @param array $row
     *
     * @return \Illuminate->Database->Eloquent->Model|null
     */
    public function model(array $row): ?EloquentModel
    {
        return new Thr([
            'blth' => $row['blth_mm_yyyy'],
            'nip' => $row['nip'],
            'nama_pegawai' => $row['nama'],
            'jenis_thr' => $row['jenis_thr_1idul_fitri_2natal_3nyepi_4waisak'],
            'agama' => $row['agama'],
            'koef' => $row['koef'] ?? 0,
            'p1' => $row['p1'] ?? 0,
            'thr_amount' => $row['thr'] ?? 0,
            'bulan_awal' => $row['bulan_awal_mm_yyyy'],
            'bulan_akhir' => $row['bulan_akhir_mm_yyyy'],
            'jumlah_bulan' => $row['jumlah_bulan'] ?? 0,
            'bank' => $row['bank'],
            'rekening' => $row['rekening'],
            'atas_nama' => $row['atas_nama'],
        ]);
    }

    public function uniqueBy(): array
    {
        return ['nip', 'blth', 'jenis_thr'];
    }

    public function rules(): array
    {
        return [
            'blth_mm_yyyy' => 'required|string|regex:/^(0[1-9]|1[0-2])-\d{4}$/',
            'nip' => 'required|string|max:255',
            'nama' => 'required|string|max:255',
            'jenis_thr_1idul_fitri_2natal_3nyepi_4waisak' => 'required|integer|in:1,2,3,4',
            'agama' => 'nullable|string|max:255',
            'koef' => 'nullable|numeric',
            'p1' => 'nullable|numeric',
            'thr' => 'nullable|numeric',
            'bulan_awal_mm_yyyy' => 'nullable|string|regex:/^(0[1-9]|1[0-2])-\d{4}$/',
            'bulan_akhir_mm_yyyy' => 'nullable|string|regex:/^(0[1-9]|1[0-2])-\d{4}$/',
            'jumlah_bulan' => 'nullable|integer',
            'bank' => 'nullable|string|max:255',
            'rekening' => 'nullable|string|max:255',
            'atas_nama' => 'nullable|string|max:255',
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'blth_mm_yyyy.regex' => 'Format BLTH harus MM-YYYY (contoh: 01-2023).',
            'jenis_thr_1idul_fitri_2natal_3nyepi_4waisak.in' => 'Jenis THR harus 1 (Idul Fitri), 2 (Natal), 3 (Nyepi), atau 4 (Waisak).',
            'bulan_awal_mm_yyyy.regex' => 'Format Bulan Awal harus MM-YYYY (contoh: 01-2023).',
            'bulan_akhir_mm_yyyy.regex' => 'Format Bulan Akhir harus MM-YYYY (contoh: 12-2023).',
        ];
    }
}
