@extends('layout.master')

@push('plugin-styles')
    {{-- Tambahkan style jika diperlukan --}}
@endpush

@section('content')
<nav class="page-breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('tantiem.index') }}">Tantiem</a></li>
        <li class="breadcrumb-item active" aria-current="page">Edit Data</li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title">Edit Data Tantiem</h6>
                <form action="{{ route('tantiem.update', $tantiem->id) }}" method="POST" class="forms-sample">
                    @csrf
                    @method('PUT')
                    <div class="form-group row">
                        <label for="tahun" class="col-sm-3 col-form-label">Tahun Realisasi <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="number" class="form-control @error('tahun') is-invalid @enderror" id="tahun" name="tahun" value="{{ old('tahun', $tantiem->tahun) }}" placeholder="Tahun (contoh: 2023)" required min="1900" max="2100">
                            @error('tahun')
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
                                    <option value="{{ $key }}" {{ old('blth_bulan', $tantiem->blth_bulan_edit) == $key ? 'selected' : '' }}>{{ $value }}</option>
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
                            <input type="text" class="form-control @error('nip') is-invalid @enderror" id="nip" name="nip" value="{{ old('nip', $tantiem->nip) }}" placeholder="NIP Pegawai" required>
                            @error('nip')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="nama_pegawai" class="col-sm-3 col-form-label">Nama Pegawai <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control @error('nama_pegawai') is-invalid @enderror" id="nama_pegawai" name="nama_pegawai" value="{{ old('nama_pegawai', $tantiem->nama_pegawai) }}" placeholder="Nama Pegawai" required>
                            @error('nama_pegawai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="jabatan" class="col-sm-3 col-form-label">Jabatan</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control @error('jabatan') is-invalid @enderror" id="jabatan" name="jabatan" value="{{ old('jabatan', $tantiem->jabatan) }}" placeholder="Jabatan">
                            @error('jabatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="jumlah_tantiem" class="col-sm-3 col-form-label">Jumlah Tantiem</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('jumlah_tantiem') is-invalid @enderror" id="jumlah_tantiem" name="jumlah_tantiem" value="{{ old('jumlah_tantiem', $tantiem->jumlah_tantiem) }}" placeholder="Jumlah Tantiem (Rupiah)">
                            @error('jumlah_tantiem')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="pph21" class="col-sm-3 col-form-label">PPh 21</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('pph21') is-invalid @enderror" id="pph21" name="pph21" value="{{ old('pph21', $tantiem->pph21) }}" placeholder="Jumlah PPh 21">
                            @error('pph21')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary mr-2">Update</button>
                    <a href="{{ route('tantiem.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('custom-scripts')
    {{-- Tambahkan script jika diperlukan --}}
@endpush
