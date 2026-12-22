@extends('layout.master')

@section('content')
<nav class="page-breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('jenis-keluarga.index') }}">Jenis Keluarga</a></li>
        <li class="breadcrumb-item active" aria-current="page">Ubah</li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title">Ubah Jenis Keluarga</h6>
                @include('components.alert')
                <form action="{{ route('jenis-keluarga.update', $jenisKeluarga->id) }}" method="POST" class="forms-sample">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="id_jenis_keluarga" class="form-label">ID Jenis Keluarga</label>
                        <input type="text" class="form-control" id="id_jenis_keluarga" name="id_jenis_keluarga" maxlength="10" value="{{ old('id_jenis_keluarga', $jenisKeluarga->id_jenis_keluarga) }}" required />
                    </div>
                    <div class="mb-3">
                        <label for="label" class="form-label">Label</label>
                        <input type="text" class="form-control" id="label" name="label" maxlength="60" value="{{ old('label', $jenisKeluarga->label) }}" required />
                    </div>
                    <button type="submit" class="btn btn-primary me-2">Simpan</button>
                    <a href="{{ route('jenis-keluarga.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection



