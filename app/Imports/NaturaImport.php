<?php

namespace App\Imports;

use App\Models\Natura;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithUpserts;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Database\Eloquent\Model as EloquentModel;

class NaturaImport implements ToModel, WithHeadingRow, WithUpserts, WithValidation
{
    /**
     * @param array $row
     *
     * @return \Illuminate->Database->Eloquent->Model|null
     */
    public function model(array $row): ?EloquentModel
    {
        return new Natura([
            'tahun_realisasi' => (string) $row['blth_tahun_yyyy'],
            'bulan_realisasi' => (string) $row['bulan_mm'],
            'nip' => $row['nip'],
            'nama_pegawai' => $row['nama_pegawai'],
            'jabatan' => $row['jabatan'],
            'cop_kendaraan' => $row['cop_kendaraan'] ?? 0,
            'fasilitas_hp' => $row['fasilitas_hp'] ?? 0,
            'reimburse_kesehatan' => $row['reimburse_kesehatan'] ?? 0,
            'asuransi_kesehatan' => $row['asuransi_kesehatan'] ?? 0,
            'sarana_kerja' => $row['sarana_kerja'] ?? 0,
            'sppd_manual' => $row['sppd_manual'] ?? 0,
            'asuransi_purna_jabatan' => $row['asuransi_purna_jabatan'] ?? 0,
            'medical_check_up' => $row['medical_check_up'] ?? 0,
            'non_rutin_penyesuaian' => $row['non_rutin_penyesuaian'] ?? 0,
        ]);
    }

    public function uniqueBy(): array
    {
        return ['nip', 'tahun_realisasi', 'bulan_realisasi'];
    }

    public function rules(): array
    {
        return [
            'blth_tahun_yyyy' => 'required|numeric|digits:4',
            'bulan_mm' => 'required|string|size:2|regex:/^(0[1-9]|1[0-2])$/',
            'nip' => 'required|string|max:255',
            'nama_pegawai' => 'required|string|max:255',
            'jabatan' => 'nullable|string|max:255',
            'cop_kendaraan' => 'nullable|numeric',
            'fasilitas_hp' => 'nullable|numeric',
            'reimburse_kesehatan' => 'nullable|numeric',
            'asuransi_kesehatan' => 'nullable|numeric',
            'sarana_kerja' => 'nullable|numeric',
            'sppd_manual' => 'nullable|numeric',
            'asuransi_purna_jabatan' => 'nullable|numeric',
            'medical_check_up' => 'nullable|numeric',
            'non_rutin_penyesuaian' => 'nullable|numeric',
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'blth_tahun_yyyy.digits' => 'BLTH (Tahun) harus 4 digit angka.',
            'bulan_mm.size' => 'Bulan harus 2 digit.',
            'bulan_mm.regex' => 'Format Bulan harus MM (contoh: 01, 12).',
        ];
    }
}
