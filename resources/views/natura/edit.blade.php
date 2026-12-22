@extends('layout.master')

@push('plugin-styles')
    {{-- Tambahkan style jika diperlukan --}}
@endpush

@section('content')
<nav class="page-breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('natura.index') }}">Natura</a></li>
        <li class="breadcrumb-item active" aria-current="page">Edit Data</li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title">Edit Data Natura</h6>
                <form action="{{ route('natura.update', $natura->id) }}" method="POST" class="forms-sample">
                    @csrf
                    @method('PUT')
                    <div class="form-group row">
                        <label for="tahun_realisasi" class="col-sm-3 col-form-label">Tahun Realisasi <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="number" class="form-control @error('tahun_realisasi') is-invalid @enderror" id="tahun_realisasi" name="tahun_realisasi" value="{{ old('tahun_realisasi', $natura->tahun_realisasi) }}" placeholder="Tahun (contoh: 2023)" required min="1900" max="2100">
                            @error('tahun_realisasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="bulan_realisasi" class="col-sm-3 col-form-label">Bulan Realisasi <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <select class="form-control @error('bulan_realisasi') is-invalid @enderror" id="bulan_realisasi" name="bulan_realisasi" required>
                                <option value="">Pilih Bulan</option>
                                @foreach($months as $key => $value)
                                    <option value="{{ $key }}" {{ old('bulan_realisasi', $natura->bulan_realisasi) == $key ? 'selected' : '' }}>{{ $value }}</option>
                                @endforeach
                            </select>
                            @error('bulan_realisasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="nip" class="col-sm-3 col-form-label">NIP <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control @error('nip') is-invalid @enderror" id="nip" name="nip" value="{{ old('nip', $natura->nip) }}" placeholder="NIP Pegawai" required>
                            @error('nip')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="nama_pegawai" class="col-sm-3 col-form-label">Nama Pegawai <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control @error('nama_pegawai') is-invalid @enderror" id="nama_pegawai" name="nama_pegawai" value="{{ old('nama_pegawai', $natura->nama_pegawai) }}" placeholder="Nama Pegawai" required>
                            @error('nama_pegawai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="jabatan" class="col-sm-3 col-form-label">Jabatan</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control @error('jabatan') is-invalid @enderror" id="jabatan" name="jabatan" value="{{ old('jabatan', $natura->jabatan) }}" placeholder="Jabatan">
                            @error('jabatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <hr class="my-4">
                    <h6 class="card-title mt-4">Detail Natura (Nilai Rupiah)</h6>
                    <div class="form-group row">
                        <label for="cop_kendaraan" class="col-sm-3 col-form-label">COP Kendaraan</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('cop_kendaraan') is-invalid @enderror" id="cop_kendaraan" name="cop_kendaraan" value="{{ old('cop_kendaraan', $natura->cop_kendaraan) }}" placeholder="Nilai COP Kendaraan">
                            @error('cop_kendaraan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="fasilitas_hp" class="col-sm-3 col-form-label">Fasilitas HP</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('fasilitas_hp') is-invalid @enderror" id="fasilitas_hp" name="fasilitas_hp" value="{{ old('fasilitas_hp', $natura->fasilitas_hp) }}" placeholder="Nilai Fasilitas HP">
                            @error('fasilitas_hp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="reimburse_kesehatan" class="col-sm-3 col-form-label">Reimburse Kesehatan</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('reimburse_kesehatan') is-invalid @enderror" id="reimburse_kesehatan" name="reimburse_kesehatan" value="{{ old('reimburse_kesehatan', $natura->reimburse_kesehatan) }}" placeholder="Nilai Reimburse Kesehatan">
                            @error('reimburse_kesehatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="asuransi_kesehatan" class="col-sm-3 col-form-label">Asuransi Kesehatan</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('asuransi_kesehatan') is-invalid @enderror" id="asuransi_kesehatan" name="asuransi_kesehatan" value="{{ old('asuransi_kesehatan', $natura->asuransi_kesehatan) }}" placeholder="Nilai Asuransi Kesehatan">
                            @error('asuransi_kesehatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="sarana_kerja" class="col-sm-3 col-form-label">Sarana Kerja</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('sarana_kerja') is-invalid @enderror" id="sarana_kerja" name="sarana_kerja" value="{{ old('sarana_kerja', $natura->sarana_kerja) }}" placeholder="Nilai Sarana Kerja">
                            @error('sarana_kerja')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="sppd_manual" class="col-sm-3 col-form-label">SPPD Manual</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('sppd_manual') is-invalid @enderror" id="sppd_manual" name="sppd_manual" value="{{ old('sppd_manual', $natura->sppd_manual) }}" placeholder="Nilai SPPD Manual">
                            @error('sppd_manual')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="asuransi_purna_jabatan" class="col-sm-3 col-form-label">Asuransi Purna Jabatan</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('asuransi_purna_jabatan') is-invalid @enderror" id="asuransi_purna_jabatan" name="asuransi_purna_jabatan" value="{{ old('asuransi_purna_jabatan', $natura->asuransi_purna_jabatan) }}" placeholder="Nilai Asuransi Purna Jabatan">
                            @error('asuransi_purna_jabatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="medical_check_up" class="col-sm-3 col-form-label">Medical Check Up</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('medical_check_up') is-invalid @enderror" id="medical_check_up" name="medical_check_up" value="{{ old('medical_check_up', $natura->medical_check_up) }}" placeholder="Nilai Medical Check Up">
                            @error('medical_check_up')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="non_rutin_penyesuaian" class="col-sm-3 col-form-label">Non Rutin Penyesuaian</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('non_rutin_penyesuaian') is-invalid @enderror" id="non_rutin_penyesuaian" name="non_rutin_penyesuaian" value="{{ old('non_rutin_penyesuaian', $natura->non_rutin_penyesuaian) }}" placeholder="Nilai Non Rutin Penyesuaian">
                            @error('non_rutin_penyesuaian')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary mr-2">Update</button>
                    <a href="{{ route('natura.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('custom-scripts')
    {{-- Tambahkan script jika diperlukan, misalnya untuk format mata uang --}}
@endpush
