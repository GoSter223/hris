@extends('layout.master')

@push('plugin-styles')
    {{-- Tambahkan style jika diperlukan --}}
@endpush

@section('content')
<nav class="page-breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('pesangon.index') }}">Pesangon</a></li>
        <li class="breadcrumb-item active" aria-current="page">Edit Data</li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title">Edit Data Pesangon</h6>
                <form action="{{ route('pesangon.update', $pesangon->id) }}" method="POST" class="forms-sample">
                    @csrf
                    @method('PUT')
                    <div class="form-group row">
                        <label for="blth_tahun" class="col-sm-3 col-form-label">Tahun (BLTH) <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="number" class="form-control @error('blth_tahun') is-invalid @enderror" id="blth_tahun" name="blth_tahun" value="{{ old('blth_tahun', $pesangon->tahun_edit) }}" placeholder="Tahun (contoh: 2023)" required min="1900" max="2100">
                            @error('blth_tahun')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="blth_bulan" class="col-sm-3 col-form-label">Bulan (BLTH) <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <select class="form-control @error('blth_bulan') is-invalid @enderror" id="blth_bulan" name="blth_bulan" required>
                                <option value="">Pilih Bulan</option>
                                @foreach($months as $key => $value)
                                    <option value="{{ $key }}" {{ old('blth_bulan', $pesangon->bulan_edit) == $key ? 'selected' : '' }}>{{ $value }}</option>
                                @endforeach
                            </select>
                            @error('blth_bulan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="nip" class="col-sm-3 col-form-label">NIP <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control @error('nip') is-invalid @enderror" id="nip" name="nip" value="{{ old('nip', $pesangon->nip) }}" placeholder="NIP Pegawai" required>
                            @error('nip')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="nama_pegawai" class="col-sm-3 col-form-label">Nama Pegawai <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control @error('nama_pegawai') is-invalid @enderror" id="nama_pegawai" name="nama_pegawai" value="{{ old('nama_pegawai', $pesangon->nama_pegawai) }}" placeholder="Nama Pegawai" required>
                            @error('nama_pegawai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="rupiah" class="col-sm-3 col-form-label">Rupiah</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('rupiah') is-invalid @enderror" id="rupiah" name="rupiah" value="{{ old('rupiah', $pesangon->rupiah) }}" placeholder="Jumlah Rupiah">
                            @error('rupiah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="bank" class="col-sm-3 col-form-label">Bank</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control @error('bank') is-invalid @enderror" id="bank" name="bank" value="{{ old('bank', $pesangon->bank) }}" placeholder="Nama Bank">
                            @error('bank')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="rekening" class="col-sm-3 col-form-label">Rekening</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control @error('rekening') is-invalid @enderror" id="rekening" name="rekening" value="{{ old('rekening', $pesangon->rekening) }}" placeholder="Nomor Rekening">
                            @error('rekening')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="atas_nama" class="col-sm-3 col-form-label">Atas Nama</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control @error('atas_nama') is-invalid @enderror" id="atas_nama" name="atas_nama" value="{{ old('atas_nama', $pesangon->atas_nama) }}" placeholder="Nama Pemilik Rekening">
                            @error('atas_nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary mr-2">Update</button>
                    <a href="{{ route('pesangon.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('custom-scripts')
    {{-- Tambahkan script jika diperlukan --}}
@endpush
