@extends('layout.master')

@section('content')
<nav class="page-breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('personal-data.index') }}">Personal Data</a></li>
        <li class="breadcrumb-item active" aria-current="page">Tambah</li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title">Input Data Pegawai HRIS</h6>
                @include('components.alert')
                <form action="{{ route('personal-data.store') }}" method="POST" class="forms-sample">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nip" class="form-label">NIP <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nip') is-invalid @enderror" id="nip" name="nip" value="{{ old('nip') }}" required>
                                @error('nip')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nama_lengkap" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nama_lengkap') is-invalid @enderror" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required>
                                @error('nama_lengkap')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="start_date" class="form-label">Start Date</label>
                                <input type="date" class="form-control @error('start_date') is-invalid @enderror" id="start_date" name="start_date" value="{{ old('start_date') }}">
                                @error('start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="end_date" class="form-label">End Date</label>
                                <input type="date" class="form-control @error('end_date') is-invalid @enderror" id="end_date" name="end_date" value="{{ old('end_date') }}">
                                @error('end_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tgl_masuk" class="form-label">Tanggal Masuk</label>
                                <input type="date" class="form-control @error('tgl_masuk') is-invalid @enderror" id="tgl_masuk" name="tgl_masuk" value="{{ old('tgl_masuk') }}">
                                @error('tgl_masuk')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tgl_capeg" class="form-label">Tanggal CAPEG</label>
                                <input type="date" class="form-control @error('tgl_capeg') is-invalid @enderror" id="tgl_capeg" name="tgl_capeg" value="{{ old('tgl_capeg') }}">
                                @error('tgl_capeg')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tgl_tetap" class="form-label">Tanggal Tetap</label>
                                <input type="date" class="form-control @error('tgl_tetap') is-invalid @enderror" id="tgl_tetap" name="tgl_tetap" value="{{ old('tgl_tetap') }}">
                                @error('tgl_tetap')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="title" class="form-label">Title</label>
                                <select class="form-control @error('title') is-invalid @enderror" id="title" name="title">
                                    <option value="">Pilih Title</option>
                                    @foreach($titles as $title)
                                        <option value="{{ $title->kode }}" {{ old('title') == $title->kode ? 'selected' : '' }}>
                                            {{ $title->label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="gelar_depan" class="form-label">Gelar Depan</label>
                                <select class="form-control @error('gelar_depan') is-invalid @enderror" id="gelar_depan" name="gelar_depan">
                                    <option value="">Pilih Gelar Depan</option>
                                    @foreach($gelarDepans as $gelar)
                                        <option value="{{ $gelar->kode }}" {{ old('gelar_depan') == $gelar->kode ? 'selected' : '' }}>
                                            {{ $gelar->label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('gelar_depan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="gelar_belakang" class="form-label">Gelar Belakang</label>
                                <select class="form-control @error('gelar_belakang') is-invalid @enderror" id="gelar_belakang" name="gelar_belakang">
                                    <option value="">Pilih Gelar Belakang</option>
                                    @foreach($gelarBelakangs as $gelar)
                                        <option value="{{ $gelar->kode }}" {{ old('gelar_belakang') == $gelar->kode ? 'selected' : '' }}>
                                            {{ $gelar->label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('gelar_belakang')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="know_as" class="form-label">Know As</label>
                                <input type="text" class="form-control @error('know_as') is-invalid @enderror" id="know_as" name="know_as" value="{{ old('know_as') }}">
                                @error('know_as')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                                <input type="text" class="form-control @error('tempat_lahir') is-invalid @enderror" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir') }}">
                                @error('tempat_lahir')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tgl_lahir" class="form-label">Tanggal Lahir</label>
                                <input type="date" class="form-control @error('tgl_lahir') is-invalid @enderror" id="tgl_lahir" name="tgl_lahir" value="{{ old('tgl_lahir') }}">
                                @error('tgl_lahir')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="kode_negara" class="form-label">Kode Negara</label>
                                <input type="text" class="form-control @error('kode_negara') is-invalid @enderror" id="kode_negara" name="kode_negara" value="{{ old('kode_negara', 'ID') }}">
                                @error('kode_negara')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                <select class="form-control @error('jenis_kelamin') is-invalid @enderror" id="jenis_kelamin" name="jenis_kelamin">
                                    <option value="">Pilih Jenis Kelamin</option>
                                    @foreach($jenisKelamins as $jk)
                                        <option value="{{ $jk->kode }}" {{ old('jenis_kelamin') == $jk->kode ? 'selected' : '' }}>
                                            {{ $jk->label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('jenis_kelamin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="id_agama" class="form-label">Agama</label>
                                <select class="form-control @error('id_agama') is-invalid @enderror" id="id_agama" name="id_agama">
                                    <option value="">Pilih Agama</option>
                                    @foreach($agamas as $agama)
                                        <option value="{{ $agama->id_agama }}" {{ old('id_agama') == $agama->id_agama ? 'selected' : '' }}>
                                            {{ $agama->label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_agama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status_nikah" class="form-label">Status Nikah</label>
                                <select class="form-control @error('status_nikah') is-invalid @enderror" id="status_nikah" name="status_nikah">
                                    <option value="">Pilih Status Nikah</option>
                                    @foreach($statusNikahs as $sn)
                                        <option value="{{ $sn->kode }}" {{ old('status_nikah') == $sn->kode ? 'selected' : '' }}>
                                            {{ $sn->label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('status_nikah')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tgl_nikah" class="form-label">Tanggal Nikah</label>
                                <input type="date" class="form-control @error('tgl_nikah') is-invalid @enderror" id="tgl_nikah" name="tgl_nikah" value="{{ old('tgl_nikah') }}">
                                @error('tgl_nikah')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status_warganegara" class="form-label">Status Warganegara</label>
                                <select class="form-control @error('status_warganegara') is-invalid @enderror" id="status_warganegara" name="status_warganegara">
                                    <option value="">Pilih Status Warganegara</option>
                                    @foreach($kewarganegaraans as $kw)
                                        <option value="{{ $kw->kode }}" {{ old('status_warganegara') == $kw->kode ? 'selected' : '' }}>
                                            {{ $kw->label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('status_warganegara')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="gol_darah" class="form-label">Golongan Darah</label>
                                <select class="form-control @error('gol_darah') is-invalid @enderror" id="gol_darah" name="gol_darah">
                                    <option value="">Pilih Golongan Darah</option>
                                    <option value="A" {{ old('gol_darah') == 'A' ? 'selected' : '' }}>A</option>
                                    <option value="B" {{ old('gol_darah') == 'B' ? 'selected' : '' }}>B</option>
                                    <option value="AB" {{ old('gol_darah') == 'AB' ? 'selected' : '' }}>AB</option>
                                    <option value="O" {{ old('gol_darah') == 'O' ? 'selected' : '' }}>O</option>
                                </select>
                                @error('gol_darah')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="suku" class="form-label">Suku</label>
                                <select class="form-control @error('suku') is-invalid @enderror" id="suku" name="suku">
                                    <option value="">Pilih Suku</option>
                                    @foreach($sukus as $suku)
                                        <option value="{{ $suku->kode }}" {{ old('suku') == $suku->kode ? 'selected' : '' }}>
                                            {{ $suku->label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('suku')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="telepon_utama" class="form-label">Telepon Utama</label>
                                <input type="text" class="form-control @error('telepon_utama') is-invalid @enderror" id="telepon_utama" name="telepon_utama" value="{{ old('telepon_utama') }}">
                                @error('telepon_utama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="bank_payroll" class="form-label">Bank Payroll</label>
                                <input type="text" class="form-control @error('bank_payroll') is-invalid @enderror" id="bank_payroll" name="bank_payroll" value="{{ old('bank_payroll') }}">
                                @error('bank_payroll')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="no_rek_payroll" class="form-label">No Rekening Payroll</label>
                                <input type="text" class="form-control @error('no_rek_payroll') is-invalid @enderror" id="no_rek_payroll" name="no_rek_payroll" value="{{ old('no_rek_payroll') }}">
                                @error('no_rek_payroll')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="an_payroll" class="form-label">Atas Nama Payroll</label>
                                <input type="text" class="form-control @error('an_payroll') is-invalid @enderror" id="an_payroll" name="an_payroll" value="{{ old('an_payroll') }}">
                                @error('an_payroll')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="no_bpjs_kes" class="form-label">No BPJS Kesehatan</label>
                                <input type="text" class="form-control @error('no_bpjs_kes') is-invalid @enderror" id="no_bpjs_kes" name="no_bpjs_kes" value="{{ old('no_bpjs_kes') }}">
                                @error('no_bpjs_kes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="no_bpjs_tk" class="form-label">No BPJS Tenaga Kerja</label>
                                <input type="text" class="form-control @error('no_bpjs_tk') is-invalid @enderror" id="no_bpjs_tk" name="no_bpjs_tk" value="{{ old('no_bpjs_tk') }}">
                                @error('no_bpjs_tk')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status_integrasi" class="form-label">Status Integrasi</label>
                                <select class="form-control @error('status_integrasi') is-invalid @enderror" id="status_integrasi" name="status_integrasi">
                                    <option value="">Pilih Status</option>
                                    <option value="1" {{ old('status_integrasi') == '1' ? 'selected' : '' }}>Aktif</option>
                                    <option value="0" {{ old('status_integrasi') == '0' ? 'selected' : '' }}>Non-aktif</option>
                                </select>
                                @error('status_integrasi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="remarks" class="form-label">Remarks</label>
                                <textarea class="form-control @error('remarks') is-invalid @enderror" id="remarks" name="remarks" rows="3">{{ old('remarks') }}</textarea>
                                @error('remarks')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="alasan_nonaktif" class="form-label">Alasan Non-aktif</label>
                                <textarea class="form-control @error('alasan_nonaktif') is-invalid @enderror" id="alasan_nonaktif" name="alasan_nonaktif" rows="3">{{ old('alasan_nonaktif') }}</textarea>
                                @error('alasan_nonaktif')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat" rows="3">{{ old('alamat') }}</textarea>
                                @error('alamat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-12 mt-2">
                            <button type="submit" class="btn btn-primary me-2">Simpan</button>
                            <a href="{{ route('personal-data.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection