@extends('layout.master')

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/select2/select2.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/bootstrap-datepicker/bootstrap-datepicker.min.css') }}" rel="stylesheet" />
@endpush

@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('pegawai.index') }}">Data Pegawai</a></li>
            <li class="breadcrumb-item active" aria-current="page">Tambah</li>
        </ol>
    </nav>

    @include('components.alert')

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Tambah Pegawai</h6>
                    <form class="forms-sample" action="{{ route('pegawai.store') }}" method="POST">
                        @csrf
                        
                        <!-- Informasi Dasar -->
                        <div class="row">
                            <div class="col-md-12">
                                <h6 class="text-primary mb-3">Informasi Dasar</h6>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="inputNama" class="form-label">Nama <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nama') is-invalid @enderror"
                                        id="inputNama" name="nama" value="{{ old('nama') }}" placeholder="Nama Lengkap" required>
                                    @error('nama')
                                        <label for="inputNama" class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="inputNoInduk" class="form-label">nip</label>
                                    <input type="text" class="form-control @error('nip') is-invalid @enderror"
                                        id="inputNoInduk" name="nip" value="{{ old('nip') }}" placeholder="Nomor Induk Pegawai">
                                    @error('nip')
                                        <label for="inputNoInduk" class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="inputEmail" class="form-label">Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                        id="inputEmail" name="email" value="{{ old('email') }}" placeholder="Email">
                                    @error('email')
                                        <label for="inputEmail" class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="inputPhone" class="form-label">Telepon</label>
                                    <input type="text" class="form-control @error('phone') is-invalid @enderror"
                                        id="inputPhone" name="phone" value="{{ old('phone') }}" placeholder="Nomor Telepon">
                                    @error('phone')
                                        <label for="inputPhone" class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="inputJenis" class="form-label">Jenis</label>
                                    <select class="form-control @error('jenis') is-invalid @enderror" id="inputJenis" name="jenis">
                                        <option value="">Pilih Jenis</option>
                                        <option value="Tetap" {{ old('jenis') == 'Tetap' ? 'selected' : '' }}>Tetap</option>
                                        <option value="Kontrak" {{ old('jenis') == 'Kontrak' ? 'selected' : '' }}>Kontrak</option>
                                        <option value="Freelance" {{ old('jenis') == 'Freelance' ? 'selected' : '' }}>Freelance</option>
                                    </select>
                                    @error('jenis')
                                        <label for="inputJenis" class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="inputJenisMutasi" class="form-label">Jenis Mutasi</label>
                                    <input type="text" class="form-control @error('jenis_mutasi') is-invalid @enderror"
                                        id="inputJenisMutasi" name="jenis_mutasi" value="{{ old('jenis_mutasi') }}" placeholder="Jenis Mutasi">
                                    @error('jenis_mutasi')
                                        <label for="inputJenisMutasi" class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="inputAkses" class="form-label">Akses</label>
                                    <select class="form-control @error('akses') is-invalid @enderror" id="inputAkses" name="akses">
                                        <option value="">Pilih Akses</option>
                                        <option value="Admin" {{ old('akses') == 'Admin' ? 'selected' : '' }}>Admin</option>
                                        <option value="User" {{ old('akses') == 'User' ? 'selected' : '' }}>User</option>
                                        <option value="Manager" {{ old('akses') == 'Manager' ? 'selected' : '' }}>Manager</option>
                                    </select>
                                    @error('akses')
                                        <label for="inputAkses" class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="inputTtl" class="form-label">T T L</label>
                                    <input type="text" class="form-control @error('ttl') is-invalid @enderror"
                                        id="inputTtl" name="ttl" value="{{ old('ttl') }}" placeholder="Tempat, Tanggal Lahir">
                                    @error('ttl')
                                        <label for="inputTtl" class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Informasi Jabatan -->
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <h6 class="text-primary mb-3">Informasi Jabatan</h6>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="inputJabatan" class="form-label">Jabatan</label>
                                    <input type="text" class="form-control @error('jabatan') is-invalid @enderror"
                                        id="inputJabatan" name="jabatan" value="{{ old('jabatan') }}" placeholder="Jabatan">
                                    @error('jabatan')
                                        <label for="inputJabatan" class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="inputPenempatan" class="form-label">Penempatan</label>
                                    <input type="text" class="form-control @error('penempatan') is-invalid @enderror"
                                        id="inputPenempatan" name="penempatan" value="{{ old('penempatan') }}" placeholder="Penempatan">
                                    @error('penempatan')
                                        <label for="inputPenempatan" class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="inputGrade" class="form-label">Grade</label>
                                    <select class="form-control @error('grade') is-invalid @enderror" id="inputGrade" name="grade">
                                        <option value="">Pilih Grade</option>
                                        <option value="A" {{ old('grade') == 'A' ? 'selected' : '' }}>A</option>
                                        <option value="B" {{ old('grade') == 'B' ? 'selected' : '' }}>B</option>
                                        <option value="C" {{ old('grade') == 'C' ? 'selected' : '' }}>C</option>
                                        <option value="D" {{ old('grade') == 'D' ? 'selected' : '' }}>D</option>
                                    </select>
                                    @error('grade')
                                        <label for="inputGrade" class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="inputProject" class="form-label">Project</label>
                                    <input type="text" class="form-control @error('project') is-invalid @enderror"
                                        id="inputProject" name="project" value="{{ old('project') }}" placeholder="Project">
                                    @error('project')
                                        <label for="inputProject" class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Informasi Pendidikan -->
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <h6 class="text-primary mb-3">Informasi Pendidikan</h6>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="inputPendidikan" class="form-label">Pendidikan</label>
                                    <select class="form-control @error('pendidikan') is-invalid @enderror" id="inputPendidikan" name="pendidikan">
                                        <option value="">Pilih Pendidikan</option>
                                        <option value="SD" {{ old('pendidikan') == 'SD' ? 'selected' : '' }}>SD</option>
                                        <option value="SMP" {{ old('pendidikan') == 'SMP' ? 'selected' : '' }}>SMP</option>
                                        <option value="SMA" {{ old('pendidikan') == 'SMA' ? 'selected' : '' }}>SMA</option>
                                        <option value="D3" {{ old('pendidikan') == 'D3' ? 'selected' : '' }}>D3</option>
                                        <option value="S1" {{ old('pendidikan') == 'S1' ? 'selected' : '' }}>S1</option>
                                        <option value="S2" {{ old('pendidikan') == 'S2' ? 'selected' : '' }}>S2</option>
                                        <option value="S3" {{ old('pendidikan') == 'S3' ? 'selected' : '' }}>S3</option>
                                    </select>
                                    @error('pendidikan')
                                        <label for="inputPendidikan" class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="inputJurusan" class="form-label">Jurusan</label>
                                    <input type="text" class="form-control @error('jurusan') is-invalid @enderror"
                                        id="inputJurusan" name="jurusan" value="{{ old('jurusan') }}" placeholder="Jurusan">
                                    @error('jurusan')
                                        <label for="inputJurusan" class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Informasi Bank -->
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <h6 class="text-primary mb-3">Informasi Bank</h6>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="inputBank" class="form-label">Bank</label>
                                    <input type="text" class="form-control @error('bank') is-invalid @enderror"
                                        id="inputBank" name="bank" value="{{ old('bank') }}" placeholder="Nama Bank">
                                    @error('bank')
                                        <label for="inputBank" class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="inputNoRekening" class="form-label">No Rekening</label>
                                    <input type="text" class="form-control @error('no_rekening') is-invalid @enderror"
                                        id="inputNoRekening" name="no_rekening" value="{{ old('no_rekening') }}" placeholder="Nomor Rekening">
                                    @error('no_rekening')
                                        <label for="inputNoRekening" class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="inputAtasNama" class="form-label">Atas Nama</label>
                                    <input type="text" class="form-control @error('atas_nama') is-invalid @enderror"
                                        id="inputAtasNama" name="atas_nama" value="{{ old('atas_nama') }}" placeholder="Atas Nama">
                                    @error('atas_nama')
                                        <label for="inputAtasNama" class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Informasi Tanggal -->
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <h6 class="text-primary mb-3">Informasi Tanggal</h6>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="inputTanggalMasuk" class="form-label">Tanggal Masuk</label>
                                    <input type="date" class="form-control @error('tanggal_masuk') is-invalid @enderror"
                                        id="inputTanggalMasuk" name="tanggal_masuk" value="{{ old('tanggal_masuk') }}">
                                    @error('tanggal_masuk')
                                        <label for="inputTanggalMasuk" class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="inputTanggalCapeg" class="form-label">Tanggal Capeg</label>
                                    <input type="date" class="form-control @error('tanggal_capeg') is-invalid @enderror"
                                        id="inputTanggalCapeg" name="tanggal_capeg" value="{{ old('tanggal_capeg') }}">
                                    @error('tanggal_capeg')
                                        <label for="inputTanggalCapeg" class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="inputTanggalPegawai" class="form-label">Tanggal Pegawai</label>
                                    <input type="date" class="form-control @error('tanggal_pegawai') is-invalid @enderror"
                                        id="inputTanggalPegawai" name="tanggal_pegawai" value="{{ old('tanggal_pegawai') }}">
                                    @error('tanggal_pegawai')
                                        <label for="inputTanggalPegawai" class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="inputTanggalBergabung" class="form-label">Tanggal Bergabung</label>
                                    <input type="date" class="form-control @error('tanggal_bergabung') is-invalid @enderror"
                                        id="inputTanggalBergabung" name="tanggal_bergabung" value="{{ old('tanggal_bergabung') }}">
                                    @error('tanggal_bergabung')
                                        <label for="inputTanggalBergabung" class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="inputStatusKepegawaian" class="form-label">Status Kepegawaian</label>
                                    <select class="form-control @error('status_kepegawaian') is-invalid @enderror" id="inputStatusKepegawaian" name="status_kepegawaian">
                                        <option value="">Pilih Status</option>
                                        <option value="Aktif" {{ old('status_kepegawaian') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                        <option value="Non-Aktif" {{ old('status_kepegawaian') == 'Non-Aktif' ? 'selected' : '' }}>Non-Aktif</option>
                                        <option value="Cuti" {{ old('status_kepegawaian') == 'Cuti' ? 'selected' : '' }}>Cuti</option>
                                    </select>
                                    @error('status_kepegawaian')
                                        <label for="inputStatusKepegawaian" class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Email Tambahan -->
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <h6 class="text-primary mb-3">Email Tambahan</h6>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="inputEmail1" class="form-label">Email 1</label>
                                    <input type="email" class="form-control @error('email_1') is-invalid @enderror"
                                        id="inputEmail1" name="email_1" value="{{ old('email_1') }}" placeholder="Email 1">
                                    @error('email_1')
                                        <label for="inputEmail1" class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="inputEmail2" class="form-label">Email 2</label>
                                    <input type="email" class="form-control @error('email_2') is-invalid @enderror"
                                        id="inputEmail2" name="email_2" value="{{ old('email_2') }}" placeholder="Email 2">
                                    @error('email_2')
                                        <label for="inputEmail2" class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Alamat -->
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <h6 class="text-primary mb-3">Alamat</h6>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="inputAddress" class="form-label">Alamat Lengkap</label>
                                    <textarea name="address" id="inputAddress"
                                        class="form-control @error('address') is-invalid @enderror" rows="3"
                                        placeholder="Alamat Lengkap">{{ old('address') }}</textarea>
                                    @error('address')
                                        <label for="inputAddress" class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary me-2">
                                    <i data-feather="save" class="me-1"></i>
                                    Simpan
                                </button>
                                <a href="{{ route('pegawai.index') }}" class="btn btn-secondary">
                                    <i data-feather="x" class="me-1"></i>
                                    Batal
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('plugin-scripts')
    <script src="{{ asset('assets/plugins/select2/select2.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
@endpush

@push('custom-scripts')
    <script>
        $(document).ready(function() {
            // Initialize Select2
            $('select').select2({
                placeholder: "Pilih opsi",
                allowClear: true
            });

            // Initialize Datepicker
            $('input[type="date"]').datepicker({
                format: 'yyyy-mm-dd',
                autoclose: true,
                todayHighlight: true
            });
        });
    </script>
@endpush
