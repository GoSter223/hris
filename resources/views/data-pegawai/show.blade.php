@extends('layout.master')

@push('plugin-styles')
    {{-- Tambahkan style jika diperlukan --}}
@endpush

@section('content')
<nav class="page-breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('pegawai.data-pegawai.index') }}">Data Pegawai</a></li>
        <li class="breadcrumb-item active" aria-current="page">Detail Data</li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title">Detail Data Pegawai</h6>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">nip:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">{{ $dataPegawai->nip }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Nama Pegawai:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">{{ $dataPegawai->nama_pegawai }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Jenis Pegawai:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">{{ $dataPegawai->jenis_pegawai ?? '-' }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Jenis Mutasi:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">{{ $dataPegawai->jenis_mutasi ?? '-' }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Akses Device:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">{{ $dataPegawai->akses_device ?? '-' }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Tempat Lahir:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">{{ $dataPegawai->tempat_lahir ?? '-' }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Tanggal Lahir:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">{{ $dataPegawai->tanggal_lahir ? $dataPegawai->tanggal_lahir->format('d-m-Y') : '-' }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Jabatan:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">{{ $dataPegawai->jabatan ?? '-' }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Penempatan:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">{{ $dataPegawai->penempatan ?? '-' }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Grade:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">{{ $dataPegawai->grade ?? '-' }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Pendidikan:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">{{ $dataPegawai->pendidikan ?? '-' }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Jurusan:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">{{ $dataPegawai->jurusan ?? '-' }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Bank:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">{{ $dataPegawai->bank ?? '-' }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">No Rekening:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">{{ $dataPegawai->no_rekening ?? '-' }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Atas Nama:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">{{ $dataPegawai->atas_nama ?? '-' }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Tanggal Masuk:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">{{ $dataPegawai->tgl_masuk ? $dataPegawai->tgl_masuk->format('d-m-Y') : '-' }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Tanggal CAPEG:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">{{ $dataPegawai->tgl_capeg ? $dataPegawai->tgl_capeg->format('d-m-Y') : '-' }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Tanggal Pegawai:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">{{ $dataPegawai->tgl_pegawai ? $dataPegawai->tgl_pegawai->format('d-m-Y') : '-' }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Project:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">{{ $dataPegawai->project ?? '-' }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Email 1:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">{{ $dataPegawai->email1 ?? '-' }}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Email 2:</label>
                    <div class="col-sm-9">
                        <p class="form-control-static">{{ $dataPegawai->email2 ?? '-' }}</p>
                    </div>
                </div>

                <a href="{{ route('pegawai.data-pegawai.edit', $dataPegawai->id) }}" class="btn btn-primary mr-2">Edit</a>
                <a href="{{ route('pegawai.data-pegawai.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
