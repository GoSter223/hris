@extends('layout.master')

@section('content')
<nav class="page-breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('suplisi.index') }}">Suplisi</a></li>
        <li class="breadcrumb-item active" aria-current="page">Edit Suplisi</li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-8 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Edit Data Suplisi</h4>
                <p class="card-description">Perbarui informasi Suplisi.</p>
                
                <form class="forms-sample" action="{{ route('suplisi.update', $suplisi->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group">
                        <label for="nip">NIP <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nip" name="nip" value="{{ old('nip', $suplisi->nip) }}" placeholder="NIP Pegawai" required>
                        @error('nip')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="nama_pegawai">Nama Pegawai <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_pegawai" name="nama_pegawai" value="{{ old('nama_pegawai', $suplisi->nama_pegawai) }}" placeholder="Nama Pegawai" required>
                        @error('nama_pegawai')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="bulan">Bulan (MM-YYYY) <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="bulan" name="bulan" value="{{ old('bulan', $suplisi->bulan) }}" placeholder="MM-YYYY" pattern="(0[1-9]|1[0-2])-\d{4}" required>
                        <small class="form-text text-muted">Format: MM-YYYY (contoh: 01-2023)</small>
                        @error('bulan')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="gaji">Gaji</label>
                        <input type="number" step="0.01" class="form-control" id="gaji" name="gaji" value="{{ old('gaji', $suplisi->gaji) }}" placeholder="0.00">
                        @error('gaji')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="p2_1a">P2-1A</label>
                        <input type="number" step="0.01" class="form-control" id="p2_1a" name="p2_1a" value="{{ old('p2_1a', $suplisi->p2_1a) }}" placeholder="0.00">
                        @error('p2_1a')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="p2_1b">P2-1B</label>
                        <input type="number" step="0.01" class="form-control" id="p2_1b" name="p2_1b" value="{{ old('p2_1b', $suplisi->p2_1b) }}" placeholder="0.00">
                        @error('p2_1b')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="tunjangan_lokasi">Tunjangan Lokasi</label>
                        <input type="number" step="0.01" class="form-control" id="tunjangan_lokasi" name="tunjangan_lokasi" value="{{ old('tunjangan_lokasi', $suplisi->tunjangan_lokasi) }}" placeholder="0.00">
                        @error('tunjangan_lokasi')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="tunjangan_perumahan">Tunjangan Perumahan</label>
                        <input type="number" step="0.01" class="form-control" id="tunjangan_perumahan" name="tunjangan_perumahan" value="{{ old('tunjangan_perumahan', $suplisi->tunjangan_perumahan) }}" placeholder="0.00">
                        @error('tunjangan_perumahan')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="tunjangan_transportasi">Tunjangan Transportasi</label>
                        <input type="number" step="0.01" class="form-control" id="tunjangan_transportasi" name="tunjangan_transportasi" value="{{ old('tunjangan_transportasi', $suplisi->tunjangan_transportasi) }}" placeholder="0.00">
                        @error('tunjangan_transportasi')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="bantuan_pulsa">Bantuan Pulsa</label>
                        <input type="number" step="0.01" class="form-control" id="bantuan_pulsa" name="bantuan_pulsa" value="{{ old('bantuan_pulsa', $suplisi->bantuan_pulsa) }}" placeholder="0.00">
                        @error('bantuan_pulsa')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="cuti">Cuti</label>
                        <input type="number" step="0.01" class="form-control" id="cuti" name="cuti" value="{{ old('cuti', $suplisi->cuti) }}" placeholder="0.00">
                        @error('cuti')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="thr">THR</label>
                        <input type="number" step="0.01" class="form-control" id="thr" name="thr" value="{{ old('thr', $suplisi->thr) }}" placeholder="0.00">
                        @error('thr')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="iks">IKS</label>
                        <input type="number" step="0.01" class="form-control" id="iks" name="iks" value="{{ old('iks', $suplisi->iks) }}" placeholder="0.00">
                        @error('iks')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="ikp">IKP</label>
                        <input type="number" step="0.01" class="form-control" id="ikp" name="ikp" value="{{ old('ikp', $suplisi->ikp) }}" placeholder="0.00">
                        @error('ikp')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="winduan">Winduan</label>
                        <input type="number" step="0.01" class="form-control" id="winduan" name="winduan" value="{{ old('winduan', $suplisi->winduan) }}" placeholder="0.00">
                        @error('winduan')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="honorarium_eo">Honorarium EO</label>
                        <input type="number" step="0.01" class="form-control" id="honorarium_eo" name="honorarium_eo" value="{{ old('honorarium_eo', $suplisi->honorarium_eo) }}" placeholder="0.00">
                        @error('honorarium_eo')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="total">Total</label>
                        <input type="number" step="0.01" class="form-control" id="total" name="total" value="{{ old('total', $suplisi->total) }}" placeholder="0.00">
                        @error('total')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <button type="submit" class="btn btn-primary mr-2">Perbarui Data</button>
                    <a href="{{ route('suplisi.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
