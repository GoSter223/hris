@extends('layout.master')

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/select2/select2.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/bootstrap-datepicker/bootstrap-datepicker.min.css') }}" rel="stylesheet" />
@endpush

@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('pengaturanKpp') }}">Pengaturan KPP</a></li>
            <li class="breadcrumb-item active" aria-current="page">Tambah</li>
        </ol>
    </nav>

    @include('components.alert')

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Tambah KPP</h6>
                    <form class="forms-sample" action="{{ route('pengaturanKpp.update', $pengaturanKpp->id) }}"
                        method="POST">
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
                                    <label for="inputNamaKpp" class="form-label">Nama KPP<span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nama_kpp') is-invalid @enderror"
                                        id="inputNamaKpp" name="nama_kpp" value="{{ $pengaturanKpp->nama_kpp }}"
                                        placeholder="Nama KPP" required>
                                    @error('nama_kpp')
                                        <label for="inputNamaKpp"
                                            class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="alamat_1" class="form-label">Alamat 1<span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('alamat_1') is-invalid @enderror"
                                        id="alamat_1" name="alamat_1" value="{{ $pengaturanKpp->alamat_1 }}"
                                        placeholder="Alamat 1">
                                    @error('alamat_1')
                                        <label for="alamat_1" class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="inputEmail" class="form-label">Email<span
                                            class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                        id="inputEmail" name="email" value="{{ $pengaturanKpp->email }}"
                                        placeholder="Email">
                                    @error('email')
                                        <label for="inputEmail" class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="alamat_2" class="form-label">Alamat 2<span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('alamat_2') is-invalid @enderror"
                                        id="alamat_2" name="alamat_2" value="{{ $pengaturanKpp->alamat_2 }}"
                                        placeholder="Alamat 2">
                                    @error('alamat_2')
                                        <label for="alamat_2" class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="inputPhone" class="form-label">Telepon<span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('telepon') is-invalid @enderror"
                                        id="inputPhone" name="telepon" value="{{ $pengaturanKpp->telepon }}"
                                        placeholder="Nomor Telepon">
                                    @error('telepon')
                                        <label for="inputPhone"
                                            class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Data Pemotong -->
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <h6 class="text-primary mb-3">Data Pemotong</h6>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="npwp_pemotong" class="form-label">NPWP Pemotong<span
                                            class="text-danger">*</span></label>
                                    <input type="text"
                                        class="form-control @error('npwp_pemotong') is-invalid @enderror"
                                        id="npwp_pemotong" name="npwp_pemotong"
                                        value="{{ $pengaturanKpp->npwp_pemotong }}" placeholder="NPWP Pemotong">
                                    @error('npwp_pemotong')
                                        <label for="npwp_pemotong"
                                            class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nama_pemotong" class="form-label">Nama Pemotong<span
                                            class="text-danger">*</span></label>
                                    <input type="text"
                                        class="form-control @error('nama_pemotong') is-invalid @enderror"
                                        id="nama_pemotong" name="nama_pemotong"
                                        value="{{ $pengaturanKpp->nama_pemotong }}" placeholder="Nama Pemotong">
                                    @error('nama_pemotong')
                                        <label for="nama_pemotong"
                                            class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Data Pejabat -->
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <h6 class="text-primary mb-3">Data Pejabat</h6>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="npwp_pejabat" class="form-label">NPWP Pejabat<span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('npwp_pejabat') is-invalid @enderror"
                                        id="npwp_pejabat" name="npwp_pejabat" value="{{ $pengaturanKpp->npwp_pejabat }}"
                                        placeholder="NPWP Pejabat">
                                    @error('npwp_pejabat')
                                        <label for="npwp_pejabat"
                                            class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nama_pejabat" class="form-label">Nama Pejabat<span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nama_pejabat') is-invalid @enderror"
                                        id="nama_pejabat" name="nama_pejabat" value="{{ $pengaturanKpp->nama_pejabat }}"
                                        placeholder="Nama Pejabat">
                                    @error('nama_pejabat')
                                        <label for="nama_pejabat"
                                            class="error mt-1 tx-13 text-danger">{{ $message }}</label>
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
                                <a href="{{ route('pengaturanKpp') }}" class="btn btn-secondary">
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
