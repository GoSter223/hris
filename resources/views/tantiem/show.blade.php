@extends('layout.master')

@push('plugin-styles')
    {{-- Tambahkan style jika diperlukan --}}
@endpush

@section('content')
<nav class="page-breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('tantiem.index') }}">Tantiem</a></li>
        <li class="breadcrumb-item active" aria-current="page">Detail Data</li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title">Detail Data Tantiem</h6>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Tahun Realisasi:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">{{ $tantiem->tahun }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">BLTH:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">{{ $months[$tantiem->bulan_display] ?? $tantiem->bulan_display }} - {{ $tantiem->tahun }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">NIP:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">{{ $tantiem->nip }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Nama Pegawai:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">{{ $tantiem->nama_pegawai }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Jabatan:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">{{ $tantiem->jabatan ?? '-' }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Jumlah Tantiem:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">Rp {{ number_format($tantiem->jumlah_tantiem, 2, ',', '.') }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">PPh 21:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">Rp {{ number_format($tantiem->pph21, 2, ',', '.') }}</p>
                    </div>
                </div>

                <a href="{{ route('tantiem.edit', $tantiem->id) }}" class="btn btn-primary mr-2">Edit</a>
                <a href="{{ route('tantiem.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
