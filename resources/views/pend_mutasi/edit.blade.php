@extends('layout.master')

@section('content')
<nav class="page-breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('pend-mutasi.index') }}">Pendapatan Mutasi</a></li>
        <li class="breadcrumb-item active" aria-current="page">Edit Pendapatan Mutasi</li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-8 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Edit Data Pendapatan Mutasi</h4>
                <p class="card-description">Perbarui informasi Pendapatan Mutasi.</p>
                
                <form class="forms-sample" action="{{ route('pend-mutasi.update', $pendMutasi->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group">
                        <label for="nip">NIP <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nip" name="nip" value="{{ old('nip', $pendMutasi->nip) }}" placeholder="NIP Pegawai" required>
                        @error('nip')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="nama_pegawai">Nama Pegawai <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_pegawai" name="nama_pegawai" value="{{ old('nama_pegawai', $pendMutasi->nama_pegawai) }}" placeholder="Nama Pegawai" required>
                        @error('nama_pegawai')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="tahun">Tahun <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="tahun" name="tahun" value="{{ old('tahun', $pendMutasi->tahun) }}" placeholder="YYYY" maxlength="4" required>
                        @error('tahun')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="bulan_awal">Bulan Awal (MM-YYYY) <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="bulan_awal" name="bulan_awal" value="{{ old('bulan_awal', $pendMutasi->bulan_awal) }}" placeholder="MM-YYYY" pattern="(0[1-9]|1[0-2])-\d{4}" required>
                        <small class="form-text text-muted">Format: MM-YYYY (contoh: 01-2023)</small>
                        @error('bulan_awal')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="bulan_akhir">Bulan Akhir (MM-YYYY) <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="bulan_akhir" name="bulan_akhir" value="{{ old('bulan_akhir', $pendMutasi->bulan_akhir) }}" placeholder="MM-YYYY" pattern="(0[1-9]|1[0-2])-\d{4}" required>
                        <small class="form-text text-muted">Format: MM-YYYY (contoh: 12-2023)</small>
                        @error('bulan_akhir')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="pendapatan_netto">Pendapatan Netto</label>
                        <input type="number" step="0.01" class="form-control" id="pendapatan_netto" name="pendapatan_netto" value="{{ old('pendapatan_netto', $pendMutasi->pendapatan_netto) }}" placeholder="0.00">
                        @error('pendapatan_netto')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="pph_terpotong">PPh Terpotong</label>
                        <input type="number" step="0.01" class="form-control" id="pph_terpotong" name="pph_terpotong" value="{{ old('pph_terpotong', $pendMutasi->pph_terpotong) }}" placeholder="0.00">
                        @error('pph_terpotong')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <button type="submit" class="btn btn-primary mr-2">Perbarui Data</button>
                    <a href="{{ route('pend-mutasi.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
