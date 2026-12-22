@extends('layout.master')

@section('content')
<nav class="page-breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('negara.index') }}">Negara</a></li>
        <li class="breadcrumb-item active" aria-current="page">Ubah</li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title">Ubah Negara</h6>
                @include('components.alert')
                <form action="{{ route('negara.update', $negara->id) }}" method="POST" class="forms-sample">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="kode_negara" class="form-label">Kode Negara</label>
                        <input type="text" class="form-control" id="kode_negara" name="kode_negara" maxlength="2" value="{{ old('kode_negara', $negara->kode_negara) }}" required />
                    </div>
                    <div class="mb-3">
                        <label for="nama_negara" class="form-label">Nama Negara</label>
                        <input type="text" class="form-control" id="nama_negara" name="nama_negara" maxlength="60" value="{{ old('nama_negara', $negara->nama_negara) }}" required />
                    </div>
                    <button type="submit" class="btn btn-primary me-2">Simpan</button>
                    <a href="{{ route('negara.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection


