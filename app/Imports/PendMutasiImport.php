<?php

namespace App\Imports;

use App\Models\PendMutasi;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithUpserts;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Database\Eloquent\Model as EloquentModel;

class PendMutasiImport implements ToModel, WithHeadingRow, WithUpserts, WithValidation
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row): ?EloquentModel
    {
        return new PendMutasi([
            'nip' => $row['nip'],
            'nama_pegawai' => $row['nama_pegawai'],
            'tahun' => (string) $row['tahun'],
            'bulan_awal' => (string) $row['bulan_awal'],
            'bulan_akhir' => (string) $row['bulan_akhir'],
            'pendapatan_netto' => $row['pendapatan_netto'] ?? 0,
            'pph_terpotong' => $row['pph_terpotong'] ?? 0,
        ]);
    }

    public function uniqueBy(): array
    {
        return ['nip', 'tahun', 'bulan_awal', 'bulan_akhir'];
    }

    public function rules(): array
    {
        return [
            'nip' => 'required|string|max:255',
            'nama_pegawai' => 'required|string|max:255',
            'tahun' => 'required|numeric|digits:4',
            'bulan_awal' => 'required|string|regex:/^(0[1-9]|1[0-2])-\d{4}$/',
            'bulan_akhir' => 'required|string|regex:/^(0[1-9]|1[0-2])-\d{4}$/',
            'pendapatan_netto' => 'nullable|numeric',
            'pph_terpotong' => 'nullable|numeric',
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'bulan_awal.regex' => 'Format Bulan Awal harus MM-YYYY (contoh: 01-2023).',
            'bulan_akhir.regex' => 'Format Bulan Akhir harus MM-YYYY (contoh: 12-2023).',
            'tahun.digits' => 'Tahun harus 4 digit angka.',
        ];
    }
}
