@extends('layout.master')

@section('content')
<nav class="page-breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('provinsi.index') }}">Provinsi</a></li>
        <li class="breadcrumb-item active" aria-current="page">Ubah</li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title">Ubah Provinsi</h6>
                @include('components.alert')
                <form action="{{ route('provinsi.update', $provinsi->id) }}" method="POST" class="forms-sample">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="id_provinsi" class="form-label">ID Provinsi</label>
                        <input type="text" class="form-control" id="id_provinsi" name="id_provinsi" maxlength="3" value="{{ old('id_provinsi', $provinsi->id_provinsi) }}" required />
                    </div>
                    <div class="mb-3">
                        <label for="nama_provinsi" class="form-label">Nama Provinsi</label>
                        <input type="text" class="form-control" id="nama_provinsi" name="nama_provinsi" maxlength="200" value="{{ old('nama_provinsi', $provinsi->nama_provinsi) }}" required />
                    </div>
                    <button type="submit" class="btn btn-primary me-2">Simpan</button>
                    <a href="{{ route('provinsi.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection



