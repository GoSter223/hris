@extends('layout.master')

@push('plugin-styles')
    {{-- Tambahkan style jika diperlukan --}}
@endpush

@section('content')
<nav class="page-breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('master-gaji.index') }}">Master Gaji</a></li>
        <li class="breadcrumb-item active" aria-current="page">Edit Data</li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title">Edit Data Master Gaji</h6>
                <form action="{{ route('master-gaji.update', $masterGaji->id) }}" method="POST" class="forms-sample">
                    @csrf
                    @method('PUT')
                    <div class="form-group row">
                        <label for="data_pegawai_organikplnt_id" class="col-sm-3 col-form-label">Pegawai <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <select class="form-control @error('data_pegawai_organikplnt_id') is-invalid @enderror" id="data_pegawai_organikplnt_id" name="data_pegawai_organikplnt_id" required>
                                <option value="">Pilih Pegawai (nip - Nama)</option>
                                @foreach($dataPegawai as $pegawai)
                                    <option value="{{ $pegawai->id }}" {{ old('data_pegawai_organikplnt_id', $masterGaji->dataPegawai->id ?? '') == $pegawai->id ? 'selected' : '' }}>
                                        {{ $pegawai->nip }} - {{ $pegawai->nama_pegawai }}
                                    </option>
                                @endforeach
                            </select>
                            @error('data_pegawai_organikplnt_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- Gaji Dasar --}}
                    <div class="form-group row">
                        <label for="gaji_dasar" class="col-sm-3 col-form-label">Gaji Dasar</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('gaji_dasar') is-invalid @enderror" id="gaji_dasar" name="gaji_dasar" value="{{ old('gaji_dasar', $masterGaji->gaji_dasar) }}" placeholder="Jumlah Gaji Dasar">
                            @error('gaji_dasar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- Honorium --}}
                    <div class="form-group row">
                        <label for="honorium" class="col-sm-3 col-form-label">Honorium</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('honorium') is-invalid @enderror" id="honorium" name="honorium" value="{{ old('honorium', $masterGaji->honorium) }}" placeholder="Jumlah Honorium">
                            @error('honorium')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- Honorer --}}
                    <div class="form-group row">
                        <label for="honorer" class="col-sm-3 col-form-label">Honorer</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('honorer') is-invalid @enderror" id="honorer" name="honorer" value="{{ old('honorer', $masterGaji->honorer) }}" placeholder="Jumlah Honorer">
                            @error('honorer')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- Tarif Grade (P1) --}}
                    <div class="form-group row">
                        <label for="tarif_grade_p1" class="col-sm-3 col-form-label">Tarif Grade (P1)</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('tarif_grade_p1') is-invalid @enderror" id="tarif_grade_p1" name="tarif_grade_p1" value="{{ old('tarif_grade_p1', $masterGaji->tarif_grade_p1) }}" placeholder="Tarif Grade P1">
                            @error('tarif_grade_p1')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- T. Posisi (P2-1A) --}}
                    <div class="form-group row">
                        <label for="t_posisi_p2_1a" class="col-sm-3 col-form-label">T. Posisi (P2-1A)</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('t_posisi_p2_1a') is-invalid @enderror" id="t_posisi_p2_1a" name="t_posisi_p2_1a" value="{{ old('t_posisi_p2_1a', $masterGaji->t_posisi_p2_1a) }}" placeholder="Tunjangan Posisi P2-1A">
                            @error('t_posisi_p2_1a')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- T. Posisi (P2-1B) --}}
                    <div class="form-group row">
                        <label for="t_posisi_p2_1b" class="col-sm-3 col-form-label">T. Posisi (P2-1B)</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('t_posisi_p2_1b') is-invalid @enderror" id="t_posisi_p2_1b" name="t_posisi_p2_1b" value="{{ old('t_posisi_p2_1b', $masterGaji->t_posisi_p2_1b) }}" placeholder="Tunjangan Posisi P2-1B">
                            @error('t_posisi_p2_1b')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- T. Lokasi --}}
                    <div class="form-group row">
                        <label for="t_lokasi" class="col-sm-3 col-form-label">T. Lokasi</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('t_lokasi') is-invalid @enderror" id="t_lokasi" name="t_lokasi" value="{{ old('t_lokasi', $masterGaji->t_lokasi) }}" placeholder="Tunjangan Lokasi">
                            @error('t_lokasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- T. Perumahan --}}
                    <div class="form-group row">
                        <label for="t_perumahan" class="col-sm-3 col-form-label">T. Perumahan</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('t_perumahan') is-invalid @enderror" id="t_perumahan" name="t_perumahan" value="{{ old('t_perumahan', $masterGaji->t_perumahan) }}" placeholder="Tunjangan Perumahan">
                            @error('t_perumahan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- T. Transportasi --}}
                    <div class="form-group row">
                        <label for="t_transportasi" class="col-sm-3 col-form-label">T. Transportasi</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('t_transportasi') is-invalid @enderror" id="t_transportasi" name="t_transportasi" value="{{ old('t_transportasi', $masterGaji->t_transportasi) }}" placeholder="Tunjangan Transportasi">
                            @error('t_transportasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- T. Komunikasi --}}
                    <div class="form-group row">
                        <label for="t_komunikasi" class="col-sm-3 col-form-label">T. Komunikasi</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('t_komunikasi') is-invalid @enderror" id="t_komunikasi" name="t_komunikasi" value="{{ old('t_komunikasi', $masterGaji->t_komunikasi) }}" placeholder="Tunjangan Komunikasi">
                            @error('t_komunikasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- DPLK Dibayar (Perusahaan) --}}
                    <div class="form-group row">
                        <label for="dplk_dibayar_perusahaan" class="col-sm-3 col-form-label">DPLK Dibayar (Perusahaan)</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('dplk_dibayar_perusahaan') is-invalid @enderror" id="dplk_dibayar_perusahaan" name="dplk_dibayar_perusahaan" value="{{ old('dplk_dibayar_perusahaan', $masterGaji->dplk_dibayar_perusahaan) }}" placeholder="DPLK Dibayar Perusahaan">
                            @error('dplk_dibayar_perusahaan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- Tunjangan Lainnya 1 (Uraian & Rupiah) --}}
                    <div class="form-group row">
                        <label for="tunjangan_lainnya1_uraian" class="col-sm-3 col-form-label">Tunjangan Lainnya (1) Uraian</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control @error('tunjangan_lainnya1_uraian') is-invalid @enderror" id="tunjangan_lainnya1_uraian" name="tunjangan_lainnya1_uraian" value="{{ old('tunjangan_lainnya1_uraian', $masterGaji->tunjangan_lainnya1_uraian) }}" placeholder="Uraian Tunjangan Lainnya 1">
                            @error('tunjangan_lainnya1_uraian')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="tunjangan_lainnya1_rupiah" class="col-sm-3 col-form-label">Tunjangan Lainnya (1) Rupiah</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('tunjangan_lainnya1_rupiah') is-invalid @enderror" id="tunjangan_lainnya1_rupiah" name="tunjangan_lainnya1_rupiah" value="{{ old('tunjangan_lainnya1_rupiah', $masterGaji->tunjangan_lainnya1_rupiah) }}" placeholder="Rupiah Tunjangan Lainnya 1">
                            @error('tunjangan_lainnya1_rupiah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- Tunjangan Lainnya 2 (Uraian & Rupiah) --}}
                    <div class="form-group row">
                        <label for="tunjangan_lainnya2_uraian" class="col-sm-3 col-form-label">Tunjangan Lainnya (2) Uraian</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control @error('tunjangan_lainnya2_uraian') is-invalid @enderror" id="tunjangan_lainnya2_uraian" name="tunjangan_lainnya2_uraian" value="{{ old('tunjangan_lainnya2_uraian', $masterGaji->tunjangan_lainnya2_uraian) }}" placeholder="Uraian Tunjangan Lainnya 2">
                            @error('tunjangan_lainnya2_uraian')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="tunjangan_lainnya2_rupiah" class="col-sm-3 col-form-label">Tunjangan Lainnya (2) Rupiah</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('tunjangan_lainnya2_rupiah') is-invalid @enderror" id="tunjangan_lainnya2_rupiah" name="tunjangan_lainnya2_rupiah" value="{{ old('tunjangan_lainnya2_rupiah', $masterGaji->tunjangan_lainnya2_rupiah) }}" placeholder="Rupiah Tunjangan Lainnya 2">
                            @error('tunjangan_lainnya2_rupiah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- Tunjangan Lainnya 3 (Uraian & Rupiah) --}}
                    <div class="form-group row">
                        <label for="tunjangan_lainnya3_uraian" class="col-sm-3 col-form-label">Tunjangan Lainnya (3) Uraian</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control @error('tunjangan_lainnya3_uraian') is-invalid @enderror" id="tunjangan_lainnya3_uraian" name="tunjangan_lainnya3_uraian" value="{{ old('tunjangan_lainnya3_uraian', $masterGaji->tunjangan_lainnya3_uraian) }}" placeholder="Uraian Tunjangan Lainnya 3">
                            @error('tunjangan_lainnya3_uraian')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="tunjangan_lainnya3_rupiah" class="col-sm-3 col-form-label">Tunjangan Lainnya (3) Rupiah</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('tunjangan_lainnya3_rupiah') is-invalid @enderror" id="tunjangan_lainnya3_rupiah" name="tunjangan_lainnya3_rupiah" value="{{ old('tunjangan_lainnya3_rupiah', $masterGaji->tunjangan_lainnya3_rupiah) }}" placeholder="Rupiah Tunjangan Lainnya 3">
                            @error('tunjangan_lainnya3_rupiah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- Tunjangan Lainnya 4 (Uraian & Rupiah) --}}
                    <div class="form-group row">
                        <label for="tunjangan_lainnya4_uraian" class="col-sm-3 col-form-label">Tunjangan Lainnya (4) Uraian</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control @error('tunjangan_lainnya4_uraian') is-invalid @enderror" id="tunjangan_lainnya4_uraian" name="tunjangan_lainnya4_uraian" value="{{ old('tunjangan_lainnya4_uraian', $masterGaji->tunjangan_lainnya4_uraian) }}" placeholder="Uraian Tunjangan Lainnya 4">
                            @error('tunjangan_lainnya4_uraian')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="tunjangan_lainnya4_rupiah" class="col-sm-3 col-form-label">Tunjangan Lainnya (4) Rupiah</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('tunjangan_lainnya4_rupiah') is-invalid @enderror" id="tunjangan_lainnya4_rupiah" name="tunjangan_lainnya4_rupiah" value="{{ old('tunjangan_lainnya4_rupiah', $masterGaji->tunjangan_lainnya4_rupiah) }}" placeholder="Rupiah Tunjangan Lainnya 4">
                            @error('tunjangan_lainnya4_rupiah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- JP (Perusahaan) Persen --}}
                    <div class="form-group row">
                        <label for="jp_perusahaan_persen" class="col-sm-3 col-form-label">JP (Perusahaan) %</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('jp_perusahaan_persen') is-invalid @enderror" id="jp_perusahaan_persen" name="jp_perusahaan_persen" value="{{ old('jp_perusahaan_persen', $masterGaji->jp_perusahaan_persen) }}" placeholder="JP Perusahaan Persen">
                            @error('jp_perusahaan_persen')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- JP (Perusahaan) Rupiah --}}
                    <div class="form-group row">
                        <label for="jp_perusahaan_rupiah" class="col-sm-3 col-form-label">JP (Perusahaan) Rupiah</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('jp_perusahaan_rupiah') is-invalid @enderror" id="jp_perusahaan_rupiah" name="jp_perusahaan_rupiah" value="{{ old('jp_perusahaan_rupiah', $masterGaji->jp_perusahaan_rupiah) }}" placeholder="JP Perusahaan Rupiah">
                            @error('jp_perusahaan_rupiah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- JKM (Perusahaan) Persen --}}
                    <div class="form-group row">
                        <label for="jkm_perusahaan_persen" class="col-sm-3 col-form-label">JKM (Perusahaan) %</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('jkm_perusahaan_persen') is-invalid @enderror" id="jkm_perusahaan_persen" name="jkm_perusahaan_persen" value="{{ old('jkm_perusahaan_persen', $masterGaji->jkm_perusahaan_persen) }}" placeholder="JKM Perusahaan Persen">
                            @error('jkm_perusahaan_persen')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- JKM (Perusahaan) Rupiah --}}
                    <div class="form-group row">
                        <label for="jkm_perusahaan_rupiah" class="col-sm-3 col-form-label">JKM (Perusahaan) Rupiah</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('jkm_perusahaan_rupiah') is-invalid @enderror" id="jkm_perusahaan_rupiah" name="jkm_perusahaan_rupiah" value="{{ old('jkm_perusahaan_rupiah', $masterGaji->jkm_perusahaan_rupiah) }}" placeholder="JKM Perusahaan Rupiah">
                            @error('jkm_perusahaan_rupiah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- JKK (Perusahaan) Persen --}}
                    <div class="form-group row">
                        <label for="jkk_perusahaan_persen" class="col-sm-3 col-form-label">JKK (Perusahaan) %</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('jkk_perusahaan_persen') is-invalid @enderror" id="jkk_perusahaan_persen" name="jkk_perusahaan_persen" value="{{ old('jkk_perusahaan_persen', $masterGaji->jkk_perusahaan_persen) }}" placeholder="JKK Perusahaan Persen">
                            @error('jkk_perusahaan_persen')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- JKK (Perusahaan) Rupiah --}}
                    <div class="form-group row">
                        <label for="jkk_perusahaan_rupiah" class="col-sm-3 col-form-label">JKK (Perusahaan) Rupiah</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('jkk_perusahaan_rupiah') is-invalid @enderror" id="jkk_perusahaan_rupiah" name="jkk_perusahaan_rupiah" value="{{ old('jkk_perusahaan_rupiah', $masterGaji->jkk_perusahaan_rupiah) }}" placeholder="JKK Perusahaan Rupiah">
                            @error('jkk_perusahaan_rupiah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- JHT (Perusahaan) Persen --}}
                    <div class="form-group row">
                        <label for="jht_perusahaan_persen" class="col-sm-3 col-form-label">JHT (Perusahaan) %</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('jht_perusahaan_persen') is-invalid @enderror" id="jht_perusahaan_persen" name="jht_perusahaan_persen" value="{{ old('jht_perusahaan_persen', $masterGaji->jht_perusahaan_persen) }}" placeholder="JHT Perusahaan Persen">
                            @error('jht_perusahaan_persen')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- JHT (Perusahaan) Rupiah --}}
                    <div class="form-group row">
                        <label for="jht_perusahaan_rupiah" class="col-sm-3 col-form-label">JHT (Perusahaan) Rupiah</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('jht_perusahaan_rupiah') is-invalid @enderror" id="jht_perusahaan_rupiah" name="jht_perusahaan_rupiah" value="{{ old('jht_perusahaan_rupiah', $masterGaji->jht_perusahaan_rupiah) }}" placeholder="JHT Perusahaan Rupiah">
                            @error('jht_perusahaan_rupiah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- BPJS Kes (Perusahaan) Persen --}}
                    <div class="form-group row">
                        <label for="bpjs_kes_perusahaan_persen" class="col-sm-3 col-form-label">BPJS Kes (%) (Perusahaan)</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('bpjs_kes_perusahaan_persen') is-invalid @enderror" id="bpjs_kes_perusahaan_persen" name="bpjs_kes_perusahaan_persen" value="{{ old('bpjs_kes_perusahaan_persen', $masterGaji->bpjs_kes_perusahaan_persen) }}" placeholder="BPJS Kesehatan Perusahaan Persen">
                            @error('bpjs_kes_perusahaan_persen')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- JP (Pegawai) Persen --}}
                    <div class="form-group row">
                        <label for="jp_pegawai_persen" class="col-sm-3 col-form-label">JP (Pegawai) %</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('jp_pegawai_persen') is-invalid @enderror" id="jp_pegawai_persen" name="jp_pegawai_persen" value="{{ old('jp_pegawai_persen', $masterGaji->jp_pegawai_persen) }}" placeholder="JP Pegawai Persen">
                            @error('jp_pegawai_persen')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- JP (Pegawai) Rupiah --}}
                    <div class="form-group row">
                        <label for="jp_pegawai_rupiah" class="col-sm-3 col-form-label">JP (Pegawai) Rupiah</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('jp_pegawai_rupiah') is-invalid @enderror" id="jp_pegawai_rupiah" name="jp_pegawai_rupiah" value="{{ old('jp_pegawai_rupiah', $masterGaji->jp_pegawai_rupiah) }}" placeholder="JP Pegawai Rupiah">
                            @error('jp_pegawai_rupiah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- JHT (Pegawai) Persen --}}
                    <div class="form-group row">
                        <label for="jht_pegawai_persen" class="col-sm-3 col-form-label">JHT (Pegawai) %</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('jht_pegawai_persen') is-invalid @enderror" id="jht_pegawai_persen" name="jht_pegawai_persen" value="{{ old('jht_pegawai_persen', $masterGaji->jht_pegawai_persen) }}" placeholder="JHT Pegawai Persen">
                            @error('jht_pegawai_persen')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- JHT (Pegawai) Rupiah --}}
                    <div class="form-group row">
                        <label for="jht_pegawai_rupiah" class="col-sm-3 col-form-label">JHT (Pegawai) Rupiah</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('jht_pegawai_rupiah') is-invalid @enderror" id="jht_pegawai_rupiah" name="jht_pegawai_rupiah" value="{{ old('jht_pegawai_rupiah', $masterGaji->jht_pegawai_rupiah) }}" placeholder="JHT Pegawai Rupiah">
                            @error('jht_pegawai_rupiah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- BPJS Kes (Pegawai) Persen --}}
                    <div class="form-group row">
                        <label for="bpjs_kes_pegawai_persen" class="col-sm-3 col-form-label">BPJS Kes (%) (Pegawai)</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('bpjs_kes_pegawai_persen') is-invalid @enderror" id="bpjs_kes_pegawai_persen" name="bpjs_kes_pegawai_persen" value="{{ old('bpjs_kes_pegawai_persen', $masterGaji->bpjs_kes_pegawai_persen) }}" placeholder="BPJS Kesehatan Pegawai Persen">
                            @error('bpjs_kes_pegawai_persen')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- Potongan Koperasi --}}
                    <div class="form-group row">
                        <label for="potongan_koperasi" class="col-sm-3 col-form-label">Potongan Koperasi</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('potongan_koperasi') is-invalid @enderror" id="potongan_koperasi" name="potongan_koperasi" value="{{ old('potongan_koperasi', $masterGaji->potongan_koperasi) }}" placeholder="Potongan Koperasi">
                            @error('potongan_koperasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- Potongan Bazis --}}
                    <div class="form-group row">
                        <label for="potongan_bazis" class="col-sm-3 col-form-label">Potongan Bazis</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('potongan_bazis') is-invalid @enderror" id="potongan_bazis" name="potongan_bazis" value="{{ old('potongan_bazis', $masterGaji->potongan_bazis) }}" placeholder="Potongan Bazis">
                            @error('potongan_bazis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- DPLK Persero --}}
                    <div class="form-group row">
                        <label for="dplk_persero" class="col-sm-3 col-form-label">DPLK Persero</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('dplk_persero') is-invalid @enderror" id="dplk_persero" name="dplk_persero" value="{{ old('dplk_persero', $masterGaji->dplk_persero) }}" placeholder="DPLK Persero">
                            @error('dplk_persero')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- DPLK Dibayar Pegawai Persen --}}
                    <div class="form-group row">
                        <label for="dplk_dibayar_pegawai_persen" class="col-sm-3 col-form-label">DPLK Dibayar Pegawai (%)</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('dplk_dibayar_pegawai_persen') is-invalid @enderror" id="dplk_dibayar_pegawai_persen" name="dplk_dibayar_pegawai_persen" value="{{ old('dplk_dibayar_pegawai_persen', $masterGaji->dplk_dibayar_pegawai_persen) }}" placeholder="DPLK Dibayar Pegawai Persen">
                            @error('dplk_dibayar_pegawai_persen')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- Pot. DPLK Pribadi --}}
                    <div class="form-group row">
                        <label for="pot_dplk_pribadi" class="col-sm-3 col-form-label">Pot. DPLK Pribadi</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('pot_dplk_pribadi') is-invalid @enderror" id="pot_dplk_pribadi" name="pot_dplk_pribadi" value="{{ old('pot_dplk_pribadi', $masterGaji->pot_dplk_pribadi) }}" placeholder="Potongan DPLK Pribadi">
                            @error('pot_dplk_pribadi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- COP Kendaraan --}}
                    <div class="form-group row">
                        <label for="cop_kendaraan" class="col-sm-3 col-form-label">COP Kendaraan</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('cop_kendaraan') is-invalid @enderror" id="cop_kendaraan" name="cop_kendaraan" value="{{ old('cop_kendaraan', $masterGaji->cop_kendaraan) }}" placeholder="COP Kendaraan">
                            @error('cop_kendaraan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- Iuran Peserta --}}
                    <div class="form-group row">
                        <label for="iuran_peserta" class="col-sm-3 col-form-label">Iuran Peserta</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('iuran_peserta') is-invalid @enderror" id="iuran_peserta" name="iuran_peserta" value="{{ old('iuran_peserta', $masterGaji->iuran_peserta) }}" placeholder="Iuran Peserta">
                            @error('iuran_peserta')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- Potongan BRPR --}}
                    <div class="form-group row">
                        <label for="potongan_brpr" class="col-sm-3 col-form-label">Potongan BRPR</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('potongan_brpr') is-invalid @enderror" id="potongan_brpr" name="potongan_brpr" value="{{ old('potongan_brpr', $masterGaji->potongan_brpr) }}" placeholder="Potongan BRPR">
                            @error('potongan_brpr')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- Sewa Mess --}}
                    <div class="form-group row">
                        <label for="sewa_mess" class="col-sm-3 col-form-label">Sewa Mess</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('sewa_mess') is-invalid @enderror" id="sewa_mess" name="sewa_mess" value="{{ old('sewa_mess', $masterGaji->sewa_mess) }}" placeholder="Sewa Mess">
                            @error('sewa_mess')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- Potongan Qurban --}}
                    <div class="form-group row">
                        <label for="potongan_qurban" class="col-sm-3 col-form-label">Potongan Qurban</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('potongan_qurban') is-invalid @enderror" id="potongan_qurban" name="potongan_qurban" value="{{ old('potongan_qurban', $masterGaji->potongan_qurban) }}" placeholder="Potongan Qurban">
                            @error('potongan_qurban')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- Potongan Arisan --}}
                    <div class="form-group row">
                        <label for="potongan_arisan" class="col-sm-3 col-form-label">Potongan Arisan</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('potongan_arisan') is-invalid @enderror" id="potongan_arisan" name="potongan_arisan" value="{{ old('potongan_arisan', $masterGaji->potongan_arisan) }}" placeholder="Potongan Arisan">
                            @error('potongan_arisan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- Potongan Lainnya 1 (Uraian & Rupiah) --}}
                    <div class="form-group row">
                        <label for="pot_lainnya1_uraian" class="col-sm-3 col-form-label">Potongan Lainnya (1) Uraian</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control @error('pot_lainnya1_uraian') is-invalid @enderror" id="pot_lainnya1_uraian" name="pot_lainnya1_uraian" value="{{ old('pot_lainnya1_uraian', $masterGaji->pot_lainnya1_uraian) }}" placeholder="Uraian Potongan Lainnya 1">
                            @error('pot_lainnya1_uraian')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="pot_lainnya1_rupiah" class="col-sm-3 col-form-label">Potongan Lainnya (1) Rupiah</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('pot_lainnya1_rupiah') is-invalid @enderror" id="pot_lainnya1_rupiah" name="pot_lainnya1_rupiah" value="{{ old('pot_lainnya1_rupiah', $masterGaji->pot_lainnya1_rupiah) }}" placeholder="Rupiah Potongan Lainnya 1">
                            @error('pot_lainnya1_rupiah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- Potongan Lainnya 2 (Uraian & Rupiah) --}}
                    <div class="form-group row">
                        <label for="pot_lainnya2_uraian" class="col-sm-3 col-form-label">Potongan Lainnya (2) Uraian</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control @error('pot_lainnya2_uraian') is-invalid @enderror" id="pot_lainnya2_uraian" name="pot_lainnya2_uraian" value="{{ old('pot_lainnya2_uraian', $masterGaji->pot_lainnya2_uraian) }}" placeholder="Uraian Potongan Lainnya 2">
                            @error('pot_lainnya2_uraian')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="pot_lainnya2_rupiah" class="col-sm-3 col-form-label">Potongan Lainnya (2) Rupiah</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('pot_lainnya2_rupiah') is-invalid @enderror" id="pot_lainnya2_rupiah" name="pot_lainnya2_rupiah" value="{{ old('pot_lainnya2_rupiah', $masterGaji->pot_lainnya2_rupiah) }}" placeholder="Rupiah Potongan Lainnya 2">
                            @error('pot_lainnya2_rupiah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- Potongan Lainnya 3 (Uraian & Rupiah) --}}
                    <div class="form-group row">
                        <label for="pot_lainnya3_uraian" class="col-sm-3 col-form-label">Potongan Lainnya (3) Uraian</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control @error('pot_lainnya3_uraian') is-invalid @enderror" id="pot_lainnya3_uraian" name="pot_lainnya3_uraian" value="{{ old('pot_lainnya3_uraian', $masterGaji->pot_lainnya3_uraian) }}" placeholder="Uraian Potongan Lainnya 3">
                            @error('pot_lainnya3_uraian')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="pot_lainnya3_rupiah" class="col-sm-3 col-form-label">Potongan Lainnya (3) Rupiah</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('pot_lainnya3_rupiah') is-invalid @enderror" id="pot_lainnya3_rupiah" name="pot_lainnya3_rupiah" value="{{ old('pot_lainnya3_rupiah', $masterGaji->pot_lainnya3_rupiah) }}" placeholder="Rupiah Potongan Lainnya 3">
                            @error('pot_lainnya3_rupiah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    {{-- Potongan Lainnya 4 (Uraian & Rupiah) --}}
                    <div class="form-group row">
                        <label for="pot_lainnya4_uraian" class="col-sm-3 col-form-label">Potongan Lainnya (4) Uraian</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control @error('pot_lainnya4_uraian') is-invalid @enderror" id="pot_lainnya4_uraian" name="pot_lainnya4_uraian" value="{{ old('pot_lainnya4_uraian', $masterGaji->pot_lainnya4_uraian) }}" placeholder="Uraian Potongan Lainnya 4">
                            @error('pot_lainnya4_uraian')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="pot_lainnya4_rupiah" class="col-sm-3 col-form-label">Potongan Lainnya (4) Rupiah</label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" class="form-control @error('pot_lainnya4_rupiah') is-invalid @enderror" id="pot_lainnya4_rupiah" name="pot_lainnya4_rupiah" value="{{ old('pot_lainnya4_rupiah', $masterGaji->pot_lainnya4_rupiah) }}" placeholder="Rupiah Potongan Lainnya 4">
                            @error('pot_lainnya4_rupiah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary mr-2">Update</button>
                    <a href="{{ route('master-gaji.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('custom-scripts')
    {{-- Tambahkan script jika diperlukan --}}
@endpush
