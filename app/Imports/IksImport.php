<?php

namespace App\Imports;

use App\Models\Iks;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithUpserts;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Database\Eloquent\Model as EloquentModel;

class IksImport implements ToModel, WithHeadingRow, WithUpserts, WithValidation
{
    /**
     * @param array $row
     *
     * @return \Illuminate->Database->Eloquent->Model|null
     */
    public function model(array $row): ?EloquentModel
    {
        return new Iks([
            'blth' => $row['blth_mm_yyyy'],
            'periode' => $row['periode_semester_1__semester_2'],
            'nip' => $row['nip'],
            'nama_pegawai' => $row['nama'],
            'dibayarkan' => $row['dibayarkan'] ?? 0,
            'bank' => $row['bank'],
            'rekening' => $row['rekening'],
            'atas_nama' => $row['atas_nama'],
        ]);
    }

    public function uniqueBy(): array
    {
        return ['nip', 'blth', 'periode'];
    }

    public function rules(): array
    {
        return [
            'blth_mm_yyyy' => 'required|string|regex:/^(0[1-9]|1[0-2])-\d{4}$/',
            'periode_semester_1__semester_2' => 'required|string|in:Semester 1,Semester 2',
            'nip' => 'required|string|max:255',
            'nama' => 'required|string|max:255',
            'dibayarkan' => 'nullable|numeric',
            'bank' => 'nullable|string|max:255',
            'rekening' => 'nullable|string|max:255',
            'atas_nama' => 'nullable|string|max:255',
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'blth_mm_yyyy.regex' => 'Format BLTH harus MM-YYYY (contoh: 01-2023).',
            'periode_semester_1__semester_2.in' => 'Periode harus "Semester 1" atau "Semester 2".',
        ];
    }
}
