@extends('layout.master')

@push('plugin-styles')
    {{-- Tambahkan style jika diperlukan --}}
@endpush

@section('content')
<nav class="page-breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('pegawai.data-pegawai.index') }}">Data Pegawai</a></li>
        <li class="breadcrumb-item active" aria-current="page">Edit Data</li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title">Edit Data Pegawai</h6>
                <form action="{{ route('pegawai.data-pegawai.update', $dataPegawai->id) }}" method="POST" class="forms-sample">
                    @csrf
                    @method('PUT')
                    <div class="form-group row">
                        <label for="nip" class="col-sm-3 col-form-label">nip <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control @error('nip') is-invalid @enderror" id="nip" name="nip" value="{{ old('nip', $dataPegawai->nip) }}" placeholder="Nomor Induk Pegawai" required>
                            @error('nip')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="nama_pegawai" class="col-sm-3 col-form-label">Nama Pegawai <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control @error('nama_pegawai') is-invalid @enderror" id="nama_pegawai" name="nama_pegawai" value="{{ old('nama_pegawai', $dataPegawai->nama_pegawai) }}" placeholder="Nama Lengkap Pegawai" required>
                            @error('nama_pegawai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="jenis_pegawai" class="col-sm-3 col-form-label">Jenis Pegawai</label>
                        <div class="col-sm-9">
                            <select class="form-control @error('jenis_pegawai') is-invalid @enderror" id="jenis_pegawai" name="jenis_pegawai">
                                <option value="">Pilih Jenis Pegawai</option>
                                @foreach($jenisPegawaiOptions as $option)
                                    <option value="{{ $option }}" {{ old('jenis_pegawai', $dataPegawai->jenis_pegawai) == $option ? 'selected' : '' }}>{{ $option }}</option>
                                @endforeach
                            </select>
                            @error('jenis_pegawai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="jenis_mutasi" class="col-sm-3 col-form-label">Jenis Mutasi</label>
                        <div class="col-sm-9">
                            <select class="form-control @error('jenis_mutasi') is-invalid @enderror" id="jenis_mutasi" name="jenis_mutasi">
                                <option value="">Pilih Jenis Mutasi</option>
                                @foreach($jenisMutasiOptions as $option)
                                    <option value="{{ $option }}" {{ old('jenis_mutasi', $dataPegawai->jenis_mutasi) == $option ? 'selected' : '' }}>{{ $option }}</option>
                                @endforeach
                            </select>
                            @error('jenis_mutasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="akses_device" class="col-sm-3 col-form-label">Akses Device</label>
                        <div class="col-sm-9">
                            <select class="form-control @error('akses_device') is-invalid @enderror" id="akses_device" name="akses_device">
                                <option value="">Pilih Akses Device</option>
                                @foreach($aksesDeviceOptions as $option)
                                    <option value="{{ $option }}" {{ old('akses_device', $dataPegawai->akses_device) == $option ? 'selected' : '' }}>{{ $option }}</option>
                                @endforeach
                            </select>
                            @error('akses_device')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="tempat_lahir" class="col-sm-3 col-form-label">Tempat Lahir</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control @error('tempat_lahir') is-invalid @enderror" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir', $dataPegawai->tempat_lahir) }}" placeholder="Tempat Lahir">
                            @error('tempat_lahir')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="tanggal_lahir" class="col-sm-3 col-form-label">Tanggal Lahir</label>
                        <div class="col-sm-9">
                            <input type="date" class="form-control @error('tanggal_lahir') is-invalid @enderror" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $dataPegawai->tanggal_lahir ? $dataPegawai->tanggal_lahir->format('Y-m-d') : '') }}">
                            @error('tanggal_lahir')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="jabatan" class="col-sm-3 col-form-label">Jabatan</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control @error('jabatan') is-invalid @enderror" id="jabatan" name="jabatan" value="{{ old('jabatan', $dataPegawai->jabatan) }}" placeholder="Jabatan">
                            @error('jabatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="penempatan" class="col-sm-3 col-form-label">Penempatan</label>
                        <div class="col-sm-9">
                            <select class="form-control @error('penempatan') is-invalid @enderror" id="penempatan" name="penempatan">
                                <option value="">Pilih Penempatan</option>
                                @foreach($penempatanOptions as $option)
                                    <option value="{{ $option }}" {{ old('penempatan', $dataPegawai->penempatan) == $option ? 'selected' : '' }}>{{ $option }}</option>
                                @endforeach
                            </select>
                            @error('penempatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="grade" class="col-sm-3 col-form-label">Grade</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control @error('grade') is-invalid @enderror" id="grade" name="grade" value="{{ old('grade', $dataPegawai->grade) }}" placeholder="Grade">
                            @error('grade')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="pendidikan" class="col-sm-3 col-form-label">Pendidikan</label>
                        <div class="col-sm-9">
                            <select class="form-control @error('pendidikan') is-invalid @enderror" id="pendidikan" name="pendidikan">
                                <option value="">Pilih Pendidikan</option>
                                @foreach($pendidikanOptions as $option)
                                    <option value="{{ $option }}" {{ old('pendidikan', $dataPegawai->pendidikan) == $option ? 'selected' : '' }}>{{ $option }}</option>
                                @endforeach
                            </select>
                            @error('pendidikan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="jurusan" class="col-sm-3 col-form-label">Jurusan</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control @error('jurusan') is-invalid @enderror" id="jurusan" name="jurusan" value="{{ old('jurusan', $dataPegawai->jurusan) }}" placeholder="Jurusan">
                            @error('jurusan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="bank" class="col-sm-3 col-form-label">Bank</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control @error('bank') is-invalid @enderror" id="bank" name="bank" value="{{ old('bank', $dataPegawai->bank) }}" placeholder="Bank">
                            @error('bank')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="no_rekening" class="col-sm-3 col-form-label">No Rekening</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control @error('no_rekening') is-invalid @enderror" id="no_rekening" name="no_rekening" value="{{ old('no_rekening', $dataPegawai->no_rekening) }}" placeholder="Nomor Rekening">
                            @error('no_rekening')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="atas_nama" class="col-sm-3 col-form-label">Atas Nama</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control @error('atas_nama') is-invalid @enderror" id="atas_nama" name="atas_nama" value="{{ old('atas_nama', $dataPegawai->atas_nama) }}" placeholder="Atas Nama Rekening">
                            @error('atas_nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="tgl_masuk" class="col-sm-3 col-form-label">Tanggal Masuk <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="date" class="form-control @error('tgl_masuk') is-invalid @enderror" id="tgl_masuk" name="tgl_masuk" value="{{ old('tgl_masuk', $dataPegawai->tgl_masuk ? $dataPegawai->tgl_masuk->format('Y-m-d') : '') }}" required>
                            @error('tgl_masuk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="tgl_capeg" class="col-sm-3 col-form-label">Tanggal CAPEG</label>
                        <div class="col-sm-9">
                            <input type="date" class="form-control @error('tgl_capeg') is-invalid @enderror" id="tgl_capeg" name="tgl_capeg" value="{{ old('tgl_capeg', $dataPegawai->tgl_capeg ? $dataPegawai->tgl_capeg->format('Y-m-d') : '') }}">
                            @error('tgl_capeg')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="tgl_pegawai" class="col-sm-3 col-form-label">Tanggal Pegawai</label>
                        <div class="col-sm-9">
                            <input type="date" class="form-control @error('tgl_pegawai') is-invalid @enderror" id="tgl_pegawai" name="tgl_pegawai" value="{{ old('tgl_pegawai', $dataPegawai->tgl_pegawai ? $dataPegawai->tgl_pegawai->format('Y-m-d') : '') }}">
                            @error('tgl_pegawai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="project" class="col-sm-3 col-form-label">Project</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control @error('project') is-invalid @enderror" id="project" name="project" value="{{ old('project', $dataPegawai->project) }}" placeholder="Nama Project">
                            @error('project')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="email1" class="col-sm-3 col-form-label">Email 1</label>
                        <div class="col-sm-9">
                            <input type="email" class="form-control @error('email1') is-invalid @enderror" id="email1" name="email1" value="{{ old('email1', $dataPegawai->email1) }}" placeholder="Email Utama">
                            @error('email1')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="email2" class="col-sm-3 col-form-label">Email 2</label>
                        <div class="col-sm-9">
                            <input type="email" class="form-control @error('email2') is-invalid @enderror" id="email2" name="email2" value="{{ old('email2', $dataPegawai->email2) }}" placeholder="Email Cadangan">
                            @error('email2')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary mr-2">Update</button>
                    <a href="{{ route('pegawai.data-pegawai.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('custom-scripts')
    {{-- Tambahkan script jika diperlukan --}}
@endpush
