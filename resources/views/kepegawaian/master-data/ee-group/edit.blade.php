@extends('layout.master')

@section('content')
<nav class="page-breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('ee-group.index') }}">EE Group</a></li>
        <li class="breadcrumb-item active" aria-current="page">Ubah</li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title">Ubah EE Group</h6>
                @include('components.alert')
                <form action="{{ route('ee-group.update', $eeGroup->id) }}" method="POST" class="forms-sample">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="kode_ee_group" class="form-label">Kode</label>
                        <input type="text" class="form-control" id="kode_ee_group" name="kode_ee_group" maxlength="10" value="{{ old('kode_ee_group', $eeGroup->kode_ee_group) }}" required />
                    </div>
                    <div class="mb-3">
                        <label for="ee_group" class="form-label">EE Group</label>
                        <input type="text" class="form-control" id="ee_group" name="ee_group" maxlength="200" value="{{ old('ee_group', $eeGroup->ee_group) }}" required />
                    </div>
                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <input type="text" class="form-control" id="keterangan" name="keterangan" maxlength="200" value="{{ old('keterangan', $eeGroup->keterangan) }}" />
                    </div>
                    <button type="submit" class="btn btn-primary me-2">Simpan</button>
                    <a href="{{ route('ee-group.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection


