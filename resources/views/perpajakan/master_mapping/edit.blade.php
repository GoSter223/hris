@extends('layout.master')

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/select2/select2.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/bootstrap-datepicker/bootstrap-datepicker.min.css') }}" rel="stylesheet" />
@endpush

@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('masterMapping') }}">Master Mapping</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit</li>
        </ol>
    </nav>

    @include('components.alert')

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Edit Master Mapping</h6>
                    <form class="forms-sample" action="{{ route('masterMapping.update', $masterMapping->id) }}"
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
                                    <label for="inputNamaKpp" class="form-label">Kolom<span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('kolom') is-invalid @enderror"
                                        id="inputNamaKpp" name="kolom" value="{{ $masterMapping->kolom }}"
                                        placeholder="Kolom" required readonly>
                                    @error('kolom')
                                        <label for="inputNamaKpp"
                                            class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="alamat_1" class="form-label">Kode Akun<span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('kode_akun') is-invalid @enderror"
                                        id="kode_akun" name="kode_akun" value="{{ $masterMapping->kode_akun }}"
                                        placeholder="Kode Akun">
                                    @error('kode_akun')
                                        <label for="kode_akun" class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="uraian" class="form-label">Uraian<span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('uraian') is-invalid @enderror"
                                        id="uraian" name="uraian" value="{{ $masterMapping->uraian }}"
                                        placeholder="Uraian">
                                    @error('uraian')
                                        <label for="uraian" class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="item_no" class="form-label">Item No<span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('item_no') is-invalid @enderror"
                                        id="item_no" name="item_no" value="{{ $masterMapping->item_no }}"
                                        placeholder="Item No">
                                    @error('item_no')
                                        <label for="item_no" class="error mt-1 tx-13 text-danger">{{ $message }}</label>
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
                                <a href="{{ route('masterMapping') }}" class="btn btn-secondary">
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
