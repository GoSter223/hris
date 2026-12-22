@extends('layout.master')

@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('cuti.index') }}">Data Cuti</a></li>
            <li class="breadcrumb-item active" aria-current="page">Ajukan Cuti</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Ajukan Cuti Baru</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            <a href="{{ route('cuti.index') }}" class="btn btn-outline-primary btn-icon-text">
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
                    <h6 class="card-title">Form Pengajuan Cuti</h6>
                    <form action="{{ route('cuti.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="jenis_cuti" class="form-label">Jenis Cuti <span class="text-danger">*</span></label>
                                    <select class="form-select @error('jenis_cuti') is-invalid @enderror" 
                                            id="jenis_cuti" name="jenis_cuti" required>
                                        <option value="">Pilih Jenis Cuti</option>
                                        @foreach($jenisCuti as $jenis)
                                            <option value="{{ $jenis->kd_cuti }}" 
                                                    data-max-hari="{{ $jenis->max_hari }}"
                                                    {{ old('jenis_cuti') == $jenis->kd_cuti ? 'selected' : '' }}>
                                                {{ $jenis->nama_cuti }}
                                                @if($jenis->max_hari)
                                                    (Max: {{ $jenis->max_hari }} hari)
                                                @endif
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
                                    <label class="form-label">Informasi Jenis Cuti</label>
                                    <div id="cuti-info" class="form-text">
                                        Pilih jenis cuti untuk melihat informasi
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tgl_awal" class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('tgl_awal') is-invalid @enderror" 
                                           id="tgl_awal" name="tgl_awal" value="{{ old('tgl_awal') }}" 
                                           min="{{ date('Y-m-d') }}" required>
                                    @error('tgl_awal')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tgl_akhir" class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('tgl_akhir') is-invalid @enderror" 
                                           id="tgl_akhir" name="tgl_akhir" value="{{ old('tgl_akhir') }}" 
                                           min="{{ date('Y-m-d') }}" required>
                                    @error('tgl_akhir')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="keperluan_cuti" class="form-label">Keperluan Cuti <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('keperluan_cuti') is-invalid @enderror" 
                                      id="keperluan_cuti" name="keperluan_cuti" rows="4" 
                                      placeholder="Jelaskan keperluan cuti..." required>{{ old('keperluan_cuti') }}</textarea>
                            @error('keperluan_cuti')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="alamat" class="form-label">Alamat Selama Cuti</label>
                                    <textarea class="form-control @error('alamat') is-invalid @enderror" 
                                              id="alamat" name="alamat" rows="3" 
                                              placeholder="Alamat yang bisa dihubungi selama cuti...">{{ old('alamat') }}</textarea>
                                    @error('alamat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="telepon" class="form-label">Nomor Telepon</label>
                                    <input type="tel" class="form-control @error('telepon') is-invalid @enderror" 
                                           id="telepon" name="telepon" value="{{ old('telepon') }}"
                                           placeholder="Nomor telepon yang bisa dihubungi">
                                    @error('telepon')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <h6><i data-feather="info"></i> Informasi:</h6>
                            <ul class="mb-0">
                                <li>Pengajuan cuti akan diteruskan ke atasan untuk persetujuan</li>
                                <li>Pastikan tanggal yang dipilih tidak bertabrakan dengan izin atau cuti lain</li>
                                <li>Perhatikan batas maksimal hari untuk setiap jenis cuti</li>
                                <li>Pengajuan dapat diubah sebelum disetujui/ditolak</li>
                            </ul>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-secondary me-2" onclick="window.history.back()">
                                Batal
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i data-feather="send"></i> Ajukan Cuti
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
            const jenisCuti = document.getElementById('jenis_cuti');
            const cutiInfo = document.getElementById('cuti-info');
            const tglAwal = document.getElementById('tgl_awal');
            const tglAkhir = document.getElementById('tgl_akhir');
            
            // Jenis cuti data
            const jenisCutiData = {
                @foreach($jenisCuti as $jenis)
                    '{{ $jenis->kd_cuti }}': {
                        nama: '{{ $jenis->nama_cuti }}',
                        deskripsi: '{{ $jenis->deskripsi }}',
                        maxHari: {{ $jenis->max_hari ?? 'null' }}
                    },
                @endforeach
            };
            
            // Update info when jenis cuti changes
            jenisCuti.addEventListener('change', function() {
                const selectedValue = this.value;
                if (selectedValue && jenisCutiData[selectedValue]) {
                    const data = jenisCutiData[selectedValue];
                    let info = `<strong>${data.nama}</strong><br>${data.deskripsi}`;
                    if (data.maxHari) {
                        info += `<br><span class="text-warning">Maksimal: ${data.maxHari} hari</span>`;
                    }
                    cutiInfo.innerHTML = info;
                } else {
                    cutiInfo.innerHTML = 'Pilih jenis cuti untuk melihat informasi';
                }
            });
            
            // Set minimum date for tgl_akhir when tgl_awal changes
            tglAwal.addEventListener('change', function() {
                tglAkhir.min = this.value;
                if (tglAkhir.value && tglAkhir.value < this.value) {
                    tglAkhir.value = this.value;
                }
                validateMaxDays();
            });
            
            // Validate that tgl_akhir is not before tgl_awal
            tglAkhir.addEventListener('change', function() {
                if (tglAwal.value && this.value < tglAwal.value) {
                    alert('Tanggal selesai tidak boleh lebih awal dari tanggal mulai');
                    this.value = tglAwal.value;
                }
                validateMaxDays();
            });
            
            // Validate max days based on jenis cuti
            function validateMaxDays() {
                if (!tglAwal.value || !tglAkhir.value || !jenisCuti.value) return;
                
                const selectedOption = jenisCuti.options[jenisCuti.selectedIndex];
                const maxHari = selectedOption.getAttribute('data-max-hari');
                
                if (maxHari && maxHari !== 'null') {
                    const startDate = new Date(tglAwal.value);
                    const endDate = new Date(tglAkhir.value);
                    const diffTime = Math.abs(endDate - startDate);
                    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
                    
                    if (diffDays > parseInt(maxHari)) {
                        alert(`Maksimal ${maxHari} hari untuk jenis cuti ini`);
                        tglAkhir.value = '';
                    }
                }
            }
        });
    </script>
@endpush
