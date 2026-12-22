<?php

namespace App\Imports;

use App\Models\TunjanganCuti;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithUpserts;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Database\Eloquent\Model as EloquentModel;

class TunjanganCutiImport implements ToModel, WithHeadingRow, WithUpserts, WithValidation
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row): ?EloquentModel
    {

        return new TunjanganCuti([
            'blth' => $row['blth_mm_yyyy'],
            'nip' => $row['nip'],
            'nama_pegawai' => $row['nama'],
            'periode_masa_kerja' => $row['periode_masa_kerja'],
            'sub_periode_masa_kerja_awal' => $row['sub_periode_masa_kerja_awal_mm_yyyy'],
            'sub_periode_masa_kerja_akhir' => $row['sub_periode_masa_kerja_akhir_mm_yyyy'],
            'rupiah' => $row['rupiah'] ?? 0,
            'bank' => $row['bank'],
            'rekening' => $row['rekening'],
            'atas_nama' => $row['atas_nama'],
        ]);
    }

    public function uniqueBy(): array
    {

        return ['nip', 'blth', 'periode_masa_kerja'];
    }

    public function rules(): array
    {
        return [
            'blth_mm_yyyy' => 'required|string|regex:/^(0[1-9]|1[0-2])-\d{4}$/',
            'nip' => 'required|string|max:255',
            'nama' => 'required|string|max:255',
            'periode_masa_kerja' => 'nullable|string|max:255',
            'sub_periode_masa_kerja_awal_mm_yyyy' => 'nullable|string|regex:/^(0[1-9]|1[0-2])-\d{4}$/',
            'sub_periode_masa_kerja_akhir_mm_yyyy' => 'nullable|string|regex:/^(0[1-9]|1[0-2])-\d{4}$/',
            'rupiah' => 'nullable|numeric',
            'bank' => 'nullable|string|max:255',
            'rekening' => 'nullable|string|max:255',
            'atas_nama' => 'nullable|string|max:255',
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'blth_mm_yyyy.regex' => 'Format BLTH harus MM-YYYY (contoh: 01-2023).',
            'sub_periode_masa_kerja_awal_mm_yyyy.regex' => 'Format Sub Periode Awal harus MM-YYYY (contoh: 01-2023).',
            'sub_periode_masa_kerja_akhir_mm_yyyy.regex' => 'Format Sub Periode Akhir harus MM-YYYY (contoh: 12-2023).',
        ];
    }
}
