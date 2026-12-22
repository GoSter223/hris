@extends('layout.master')

@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ url('/vendor') }}">Vendor</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit Data</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Edit Data Vendor</h6>
                    <form class="forms-sample" action="{{ route('vendor.update', $vendor->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="mb-3">
                            <label for="input_bp_code" class="form-label">Kode Vendor</label>
                            <input type="number" class="form-control @error('bp_code') is-invalid @enderror"
                                id="input_bp_code" name="bp_code" value="{{ old('bp_code', $vendor->bp_code) }}"
                                autocomplete="off" placeholder="Kode vendor">
                            @error('bp_code')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="input_bp_name" class="form-label">Nama Vendor</label>
                            <input type="text" class="form-control @error('bp_name') is-invalid @enderror"
                                id="input_bp_name" name="bp_name" value="{{ old('bp_name', $vendor->bp_name) }}"
                                placeholder="Nama vendor">
                            @error('bp_name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary me-2">Submit</button>
                        <a href="{{ url('/vendor') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
