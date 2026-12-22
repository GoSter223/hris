@extends('layout.master')

@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('izin.index') }}">Data Izin</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit Izin</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Edit Pengajuan Izin</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            <a href="{{ route('izin.show', $izin->id) }}" class="btn btn-outline-primary btn-icon-text">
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
                    <h6 class="card-title">Form Edit Pengajuan Izin</h6>
                    <form action="{{ route('izin.update', $izin->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="jenis_izin" class="form-label">Jenis Izin <span class="text-danger">*</span></label>
                                    <select class="form-select @error('jenis_izin') is-invalid @enderror" 
                                            id="jenis_izin" name="jenis_izin" required>
                                        <option value="">Pilih Jenis Izin</option>
                                        @foreach($jenisIzin as $value => $label)
                                            <option value="{{ $value }}" 
                                                    {{ (old('jenis_izin') ?? $izin->jenis_izin) == $value ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('jenis_izin')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="eviden" class="form-label">File Bukti</label>
                                    <input type="file" class="form-control @error('eviden') is-invalid @enderror" 
                                           id="eviden" name="eviden" accept=".jpg,.jpeg,.png,.pdf">
                                    <div class="form-text">
                                        Format: JPG, PNG, PDF (Max: 2MB)
                                        @if($izin->eviden)
                                            <br>File saat ini: <a href="{{ Storage::url($izin->eviden) }}" target="_blank">Lihat file</a>
                                        @endif
                                    </div>
                                    @error('eviden')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tgl_awal" class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('tgl_awal') is-invalid @enderror" 
                                           id="tgl_awal" name="tgl_awal" 
                                           value="{{ old('tgl_awal') ?? $izin->tgl_awal->format('Y-m-d') }}" required>
                                    @error('tgl_awal')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tgl_akhir" class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('tgl_akhir') is-invalid @enderror" 
                                           id="tgl_akhir" name="tgl_akhir" 
                                           value="{{ old('tgl_akhir') ?? $izin->tgl_akhir->format('Y-m-d') }}" required>
                                    @error('tgl_akhir')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="alasan_izin" class="form-label">Alasan Izin <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('alasan_izin') is-invalid @enderror" 
                                      id="alasan_izin" name="alasan_izin" rows="4" 
                                      placeholder="Jelaskan alasan pengajuan izin..." required>{{ old('alasan_izin') ?? $izin->alasan_izin }}</textarea>
                            @error('alasan_izin')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="alert alert-warning">
                            <h6><i data-feather="alert-triangle"></i> Perhatian:</h6>
                            <ul class="mb-0">
                                <li>Perubahan data akan mereset status persetujuan</li>
                                <li>Pastikan tanggal yang dipilih tidak bertabrakan dengan cuti atau izin lain</li>
                                <li>Jika mengganti file bukti, file lama akan terhapus</li>
                            </ul>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-secondary me-2" onclick="window.history.back()">
                                Batal
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i data-feather="save"></i> Simpan Perubahan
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
            
            // Set minimum date for tgl_akhir when tgl_awal changes
            tglAwal.addEventListener('change', function() {
                tglAkhir.min = this.value;
                if (tglAkhir.value && tglAkhir.value < this.value) {
                    tglAkhir.value = this.value;
                }
            });
            
            // Validate that tgl_akhir is not before tgl_awal
            tglAkhir.addEventListener('change', function() {
                if (tglAwal.value && this.value < tglAwal.value) {
                    alert('Tanggal selesai tidak boleh lebih awal dari tanggal mulai');
                    this.value = tglAwal.value;
                }
            });
            
            // Set initial min value for tgl_akhir
            if (tglAwal.value) {
                tglAkhir.min = tglAwal.value;
            }
        });
    </script>
@endpush
