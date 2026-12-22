@extends('layout.master')

@push('plugin-styles')
    {{-- Tambahkan style jika diperlukan --}}
@endpush

@section('content')
<nav class="page-breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('pesangon.index') }}">Pesangon</a></li>
        <li class="breadcrumb-item active" aria-current="page">Detail Data</li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title">Detail Data Pesangon</h6>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">BLTH:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">{{ $months[$pesangon->bulan_display] ?? $pesangon->bulan_display }} - {{ $pesangon->tahun_display }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">NIP:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">{{ $pesangon->nip }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Nama Pegawai:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">{{ $pesangon->nama_pegawai }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Rupiah:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">Rp {{ number_format($pesangon->rupiah, 2, ',', '.') }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Bank:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">{{ $pesangon->bank ?? '-' }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Rekening:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">{{ $pesangon->rekening ?? '-' }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Atas Nama:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">{{ $pesangon->atas_nama ?? '-' }}</p>
                    </div>
                </div>

                <a href="{{ route('pesangon.edit', $pesangon->id) }}" class="btn btn-primary mr-2">Edit</a>
                <a href="{{ route('pesangon.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
