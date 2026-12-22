<?php

namespace App\Imports;

use App\Models\Suplisi;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithUpserts;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Database\Eloquent\Model as EloquentModel;

class SuplisiImport implements ToModel, WithHeadingRow, WithUpserts, WithValidation
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row): ?EloquentModel
    {
        return new Suplisi([
            'nip' => $row['nip'],
            'nama_pegawai' => $row['nama_pegawai'],
            'bulan' => (string) $row['bulan'],
            'gaji' => $row['gaji'] ?? 0,
            'p2_1a' => $row['p2_1a'] ?? 0,
            'p2_1b' => $row['p2_1b'] ?? 0,
            'tunjangan_lokasi' => $row['tunjangan_lokasi'] ?? 0,
            'tunjangan_perumahan' => $row['tunjangan_perumahan'] ?? 0,
            'tunjangan_transportasi' => $row['tunjangan_transportasi'] ?? 0,
            'bantuan_pulsa' => $row['bantuan_pulsa'] ?? 0,
            'cuti' => $row['cuti'] ?? 0,
            'thr' => $row['thr'] ?? 0,
            'iks' => $row['iks'] ?? 0,
            'ikp' => $row['ikp'] ?? 0,
            'winduan' => $row['winduan'] ?? 0,
            'honorarium_eo' => $row['honorarium_eo'] ?? 0,
            'total' => $row['total'] ?? 0,
        ]);
    }

    public function uniqueBy(): array
    {
        return ['nip', 'bulan'];
    }

    public function rules(): array
    {
        return [
            'nip' => 'required|string|max:255',
            'nama_pegawai' => 'required|string|max:255',
            'bulan' => 'required|string|regex:/^(0[1-9]|1[0-2])-\d{4}$/',
            'gaji' => 'nullable|numeric',
            'p2_1a' => 'nullable|numeric',
            'p2_1b' => 'nullable|numeric',
            'tunjangan_lokasi' => 'nullable|numeric',
            'tunjangan_perumahan' => 'nullable|numeric',
            'tunjangan_transportasi' => 'nullable|numeric',
            'bantuan_pulsa' => 'nullable|numeric',
            'cuti' => 'nullable|numeric',
            'thr' => 'nullable|numeric',
            'iks' => 'nullable|numeric',
            'ikp' => 'nullable|numeric',
            'winduan' => 'nullable|numeric',
            'honorarium_eo' => 'nullable|numeric',
            'total' => 'nullable|numeric',
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'bulan.regex' => 'Format Bulan harus MM-YYYY (contoh: 01-2023).',
        ];
    }
}
