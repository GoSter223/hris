@extends('layout.master')

@section('content')
<nav class="page-breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('jenis-dplk.index') }}">Jenis DPLK</a></li>
        <li class="breadcrumb-item active" aria-current="page">Ubah</li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title">Ubah Jenis DPLK</h6>
                @include('components.alert')
                <form action="{{ route('jenis-dplk.update', $jenisDplk->id) }}" method="POST" class="forms-sample">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="kode" class="form-label">Kode</label>
                        <input type="text" class="form-control" id="kode" name="kode" maxlength="10" value="{{ old('kode', $jenisDplk->kode) }}" required />
                    </div>
                    <div class="mb-3">
                        <label for="jenis_dplk" class="form-label">Jenis DPLK</label>
                        <input type="text" class="form-control" id="jenis_dplk" name="jenis_dplk" maxlength="60" value="{{ old('jenis_dplk', $jenisDplk->jenis_dplk) }}" required />
                    </div>
                    <button type="submit" class="btn btn-primary me-2">Simpan</button>
                    <a href="{{ route('jenis-dplk.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection



