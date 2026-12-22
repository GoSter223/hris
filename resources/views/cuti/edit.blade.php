@extends('layout.master')

@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('cuti.index') }}">Data Cuti</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit Cuti</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Edit Pengajuan Cuti</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            <a href="{{ route('cuti.show', $cuti->id) }}" class="btn btn-outline-primary btn-icon-text">
                <i class="btn-icon-prepend" data-feather="arrow-left"></i>
                Kembali
            </a>
        </div>
    </div>

    @include('components.alert')

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Form Edit Pengajuan Cuti</h6>
                    <form action="{{ route('cuti.update', $cuti->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="jenis_cuti" class="form-label">Jenis Cuti <span class="text-danger">*</span></label>
                                    <select class="form-select @error('jenis_cuti') is-invalid @enderror" 
                                            id="jenis_cuti" name="jenis_cuti" required>
                                        <option value="">Pilih Jenis Cuti</option>
                                        @foreach($jenisCuti as $jenis)
                                            <option value="{{ $jenis->kd_cuti }}" 
                                                {{ (old('jenis_cuti') ?? $cuti->jenis_cuti) == $jenis->kd_cuti ? 'selected' : '' }}>
                                                {{ $jenis->nama_cuti }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('jenis_cuti')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tgl_awal" class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                                    <input type="date" 
                                           class="form-control @error('tgl_awal') is-invalid @enderror" 
                                           id="tgl_awal" 
                                           name="tgl_awal" 
                                           value="{{ old('tgl_awal') ?? $cuti->tgl_awal }}" 
                                           required>
                                    @error('tgl_awal')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tgl_akhir" class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
                                    <input type="date" 
                                           class="form-control @error('tgl_akhir') is-invalid @enderror" 
                                           id="tgl_akhir" 
                                           name="tgl_akhir" 
                                           value="{{ old('tgl_akhir') ?? $cuti->tgl_akhir }}" 
                                           required>
                                    @error('tgl_akhir')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="hari" class="form-label">Jumlah Hari</label>
                                    <input type="number" 
                                           class="form-control @error('hari') is-invalid @enderror" 
                                           id="hari" 
                                           name="hari" 
                                           value="{{ old('hari') ?? $cuti->hari }}" 
                                           readonly>
                                    @error('hari')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Akan dihitung otomatis berdasarkan tanggal</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="alamat" class="form-label">Alamat Selama Cuti</label>
                                    <input type="text" 
                                           class="form-control @error('alamat') is-invalid @enderror" 
                                           id="alamat" 
                                           name="alamat" 
                                           value="{{ old('alamat') ?? $cuti->alamat }}" 
                                           placeholder="Masukkan alamat selama cuti">
                                    @error('alamat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="telepon" class="form-label">Nomor Telepon</label>
                                    <input type="text" 
                                           class="form-control @error('telepon') is-invalid @enderror" 
                                           id="telepon" 
                                           name="telepon" 
                                           value="{{ old('telepon') ?? $cuti->telepon }}" 
                                           placeholder="Masukkan nomor telepon">
                                    @error('telepon')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="keperluan_cuti" class="form-label">Alasan Cuti <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('keperluan_cuti') is-invalid @enderror" 
                                      id="keperluan_cuti" 
                                      name="keperluan_cuti" 
                                      rows="4" 
                                      placeholder="Masukkan alasan pengajuan cuti..." 
                                      required>{{ old('keperluan_cuti') ?? $cuti->keperluan_cuti }}</textarea>
                            @error('keperluan_cuti')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('cuti.show', $cuti->id) }}" class="btn btn-secondary">
                                <i data-feather="arrow-left"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i data-feather="save"></i> Update Cuti
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('custom-scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tglAwal = document.getElementById('tgl_awal');
            const tglAkhir = document.getElementById('tgl_akhir');
            const hariInput = document.getElementById('hari');

            function hitungHari() {
                if (tglAwal.value && tglAkhir.value) {
                    const mulai = new Date(tglAwal.value);
                    const selesai = new Date(tglAkhir.value);
                    
                    if (selesai >= mulai) {
                        const diffTime = Math.abs(selesai - mulai);
                        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
                        hariInput.value = diffDays;
                    } else {
                        hariInput.value = 0;
                        alert('Tanggal selesai harus lebih besar atau sama dengan tanggal mulai');
                    }
                }
            }

            tglAwal.addEventListener('change', hitungHari);
            tglAkhir.addEventListener('change', hitungHari);

            // Set minimum date to today
            const today = new Date().toISOString().split('T')[0];
            tglAwal.setAttribute('min', today);
            tglAkhir.setAttribute('min', today);

            // Initialize feather icons
            feather.replace();
        });
    </script>
@endpush
