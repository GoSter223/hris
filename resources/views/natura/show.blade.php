@extends('layout.master')

@push('plugin-styles')
    {{-- Tambahkan style jika diperlukan --}}
@endpush

@section('content')
<nav class="page-breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('natura.index') }}">Natura</a></li>
        <li class="breadcrumb-item active" aria-current="page">Detail Data</li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title">Detail Data Natura</h6>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Tahun Realisasi:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">{{ $natura->tahun_realisasi }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Bulan Realisasi:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">{{ $months[$natura->bulan_realisasi] ?? $natura->bulan_realisasi }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">NIP:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">{{ $natura->nip }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Nama Pegawai:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">{{ $natura->nama_pegawai }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Jabatan:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">{{ $natura->jabatan ?? '-' }}</p>
                    </div>
                </div>
                <hr class="my-4">
                <h6 class="card-title mt-4">Detail Natura (Nilai Rupiah)</h6>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">COP Kendaraan:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">Rp {{ number_format($natura->cop_kendaraan, 2, ',', '.') }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Fasilitas HP:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">Rp {{ number_format($natura->fasilitas_hp, 2, ',', '.') }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Reimburse Kesehatan:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">Rp {{ number_format($natura->reimburse_kesehatan, 2, ',', '.') }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Asuransi Kesehatan:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">Rp {{ number_format($natura->asuransi_kesehatan, 2, ',', '.') }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Sarana Kerja:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">Rp {{ number_format($natura->sarana_kerja, 2, ',', '.') }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">SPPD Manual:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">Rp {{ number_format($natura->sppd_manual, 2, ',', '.') }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Asuransi Purna Jabatan:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">Rp {{ number_format($natura->asuransi_purna_jabatan, 2, ',', '.') }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Medical Check Up:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">Rp {{ number_format($natura->medical_check_up, 2, ',', '.') }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Non Rutin Penyesuaian:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">Rp {{ number_format($natura->non_rutin_penyesuaian, 2, ',', '.') }}</p>
                    </div>
                </div>

                <a href="{{ route('natura.edit', $natura->id) }}" class="btn btn-primary mr-2">Edit</a>
                <a href="{{ route('natura.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
