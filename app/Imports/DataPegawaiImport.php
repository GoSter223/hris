<?php

namespace App\Imports;

use App\Models\DataPegawai; // Pastikan menggunakan model DataPegawai
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithUpserts; // Untuk update jika data sudah ada
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class DataPegawaiImport implements ToModel, WithHeadingRow, WithUpserts, WithValidation
{
    /**
    * @param array $row
    *
    * @return \Illuminate->Database->Eloquent->Model|null
    */
    public function model(array $row): ?\Illuminate\Database\Eloquent\Model
    {
        // Convert date strings to Carbon objects, handle potential null/empty values
        $tanggalLahir = isset($row['tanggal_lahir']) && !empty($row['tanggal_lahir']) ? Carbon::parse($row['tanggal_lahir']) : null;
        $tglMasuk = isset($row['tgl_masuk']) && !empty($row['tgl_masuk']) ? Carbon::parse($row['tgl_masuk']) : null;
        $tglCapeg = isset($row['tgl_capeg']) && !empty($row['tgl_capeg']) ? Carbon::parse($row['tgl_capeg']) : null;
        $tglPegawai = isset($row['tgl_pegawai']) && !empty($row['tgl_pegawai']) ? Carbon::parse($row['tgl_pegawai']) : null;

        return new DataPegawai([
            'nip' => $row['nip'],
            'nama_pegawai' => $row['nama_pegawai'],
            'jenis_pegawai' => $row['jenis_pegawai'],
            'jenis_mutasi' => $row['jenis_mutasi'],
            'akses_device' => $row['akses_device'],
            'tempat_lahir' => $row['tempat_lahir'],
            'tanggal_lahir' => $tanggalLahir,
            'jabatan' => $row['jabatan'],
            'penempatan' => $row['penempatan'],
            'grade' => $row['grade'],
            'pendidikan' => $row['pendidikan'],
            'jurusan' => $row['jurusan'],
            'bank' => $row['bank'],
            'no_rekening' => $row['no_rekening'],
            'atas_nama' => $row['atas_nama'],
            'tgl_masuk' => $tglMasuk,
            'tgl_capeg' => $tglCapeg,
            'tgl_pegawai' => $tglPegawai,
            'project' => $row['project'],
            'email1' => $row['email_1'],
            'email2' => $row['email_2'],
        ]);
    }

    public function uniqueBy(): array
    {
        // Tentukan kolom mana yang menjadi kunci unik untuk upsert
        return ['nip'];
    }

    public function rules(): array
    {
        // Daftar opsi untuk validasi, akan digunakan juga di DataPegawaiTemplateExport
        $jenisPegawaiOptions = [
            'BOD', 'HONOR', 'KOMISARIS', 'KOMITE AUDIT', 'OJT', 'ORGANIK', 'PLN', 'PROHIRE', 'SEKDEKOM', 'TUGAS KARYA', 'TUGAS KERJA'
        ];
        $jenisMutasiOptions = [
            'Pegawai Baru', 'Pegawai Mutasi'
        ];
        $aksesDeviceOptions = [
            'Android', 'IOS'
        ];
        $penempatanOptions = [
            'KANTOR PUSAT', 'REGION KALBAR', 'REGION KALSELTENG', 'REGION KALTIMRA', 'REGION SULUTENGGO', 'REGION SULSELRABAR',
            'REGION NUSA TENGGARA', 'REGION MALUKU - PAPUA', 'PLTMG BANGKANAI', 'AREA BERAU', 'PROJECT ULD TERSEBAR KALSELTENG',
            'SITE MASOHI', 'AREA GORONTALO', 'AREA AMBON', 'SITE BIAK', 'SITE MANOKWARI', 'AREA JAYAPURA', 'SITE TERNATE',
            'SITE SINGKAWANG', 'AREA BANJARMASIN', 'AREA BARABAI', 'AREA PALANGKARAYA', 'AREA KUALA KAPUAS', 'SITE MELAK',
            'SITE SANGGAU', 'AREA PALU', 'SITE KETAPANG', 'SITE SAMARINDA', 'SITE BONTANG', 'SITE TARAKAN', 'AREA BALIKPAPAN',
            'AREA MANADO', 'SITE WATAMPONE & PALOPO', 'AREA KENDARI', 'SITE PLTU PUNAGAYA', 'AREA KUPANG', 'SITE PLTU TALIWANG',
            'SITE SAUMLAKI', 'SITE SOFIFI', 'SITE TOBELO', 'SITE TUAL', 'SITE MERAUKE', 'SITE NABIRE', 'SITE TIMIKA',
            'SITE WAMENA', 'KANTOR PERWAKILAN PLNT', 'SITE PLTU MALINAU', 'KANTOR REGION SULAWESI 2', 'SITE SUMBAWA',
            'KANTOR SITE BIMA', 'KANTOR SITE TOLI TOLI', 'SITE TOLI TOLI', 'SITE SORONG', 'SITE TELAGA', 'SITE PLTU BARRU',
            'PUTUSSIBAU', 'SITE MAMUJU', 'AREA PANGKALANBUN', 'SITE SERUI', 'KANTOR CABANG', 'KANTOR BALIKPAPAN',
            'KANTOR CABANG BALIKPAPAN', 'KANTOR BALIKPAPAN', 'KANTOR NUSA TENGGARA', 'KANTOR', 'REGION KALIMANTAN'
        ];
        $pendidikanOptions = [
            '-', 'SD/Sederajat', 'SMP/Sederajat', 'SMA/Sederajat', 'Diploma I', 'Diploma II', 'Diploma III', 'S-1', 'S-2', 'S-3'
        ];

        return [
            // Pastikan 'unique' merujuk ke tabel 'data_pegawai_organikplnt'
            'nip' => 'required|string|max:255|unique:data_pegawai_organikplnt,nip',
            'nama_pegawai' => 'required|string|max:255',
            'jenis_pegawai' => ['nullable', Rule::in($jenisPegawaiOptions)],
            'jenis_mutasi' => ['nullable', Rule::in($jenisMutasiOptions)],
            'akses_device' => ['nullable', Rule::in($aksesDeviceOptions)],
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date_format:Y-m-d', // Sesuaikan dengan header template yang baru
            'jabatan' => 'nullable|string|max:255',
            'penempatan' => ['nullable', Rule::in($penempatanOptions)],
            'grade' => 'nullable|string|max:255',
            'pendidikan' => ['nullable', Rule::in($pendidikanOptions)],
            'jurusan' => 'nullable|string|max:255',
            'bank' => 'nullable|string|max:255',
            'no_rekening' => 'nullable|string|max:255',
            'atas_nama' => 'nullable|string|max:255',
            'tgl_masuk' => 'required|date_format:Y-m-d', // Sesuaikan dengan header template yang baru
            'tgl_capeg' => 'nullable|date_format:Y-m-d', // Sesuaikan dengan header template yang baru
            'tgl_pegawai' => 'nullable|date_format:Y-m-d', // Sesuaikan dengan header template yang baru
            'project' => 'nullable|string|max:255',
            'email_1' => 'nullable|email|max:255|unique:data_pegawai_organikplnt,email1', // Pastikan 'unique' merujuk ke tabel 'data_pegawai_organikplnt'
            'email_2' => 'nullable|email|max:255',
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'jenis_pegawai.in' => 'Jenis Pegawai tidak valid.',
            'jenis_mutasi.in' => 'Jenis Mutasi tidak valid.',
            'akses_device.in' => 'Akses Device tidak valid.',
            'penempatan.in' => 'Penempatan tidak valid.',
            'pendidikan.in' => 'Pendidikan tidak valid.',
            'tanggal_lahir.date_format' => 'Format Tanggal Lahir harus YYYY-MM-DD.',
            'tgl_masuk.date_format' => 'Format Tanggal Masuk harus YYYY-MM-DD.',
            'tgl_capeg.date_format' => 'Format Tanggal CAPEG harus YYYY-MM-DD.',
            'tgl_pegawai.date_format' => 'Format Tanggal Pegawai harus YYYY-MM-DD.',
            'nip.unique' => 'nip sudah ada di database.',
            'email_1.unique' => 'Email 1 sudah ada di database.',
        ];
    }
}
