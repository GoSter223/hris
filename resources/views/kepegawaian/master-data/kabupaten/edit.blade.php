@extends('layout.master')

@section('content')
<nav class="page-breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('kabupaten.index') }}">Kabupaten/Kota</a></li>
        <li class="breadcrumb-item active" aria-current="page">Ubah</li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title">Ubah Kabupaten/Kota</h6>
                @include('components.alert')
                <form action="{{ route('kabupaten.update', $kabupaten->id) }}" method="POST" class="forms-sample">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="id_kabupaten" class="form-label">ID Kabupaten</label>
                        <input type="text" class="form-control" id="id_kabupaten" name="id_kabupaten" maxlength="4" value="{{ old('id_kabupaten', $kabupaten->id_kabupaten) }}" required />
                    </div>
                    <div class="mb-3">
                        <label for="id_provinsi" class="form-label">Provinsi</label>
                        <select class="form-select" id="id_provinsi" name="id_provinsi" required>
                            <option value="" disabled>-- Pilih Provinsi --</option>
                            @foreach($provinsi as $p)
                                <option value="{{ $p->id_provinsi }}" {{ (old('id_provinsi', $kabupaten->id_provinsi) == $p->id_provinsi) ? 'selected' : '' }}>
                                    {{ $p->id_provinsi }} - {{ $p->nama_provinsi }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="nama_kabupaten" class="form-label">Nama Kabupaten</label>
                        <input type="text" class="form-control" id="nama_kabupaten" name="nama_kabupaten" maxlength="200" value="{{ old('nama_kabupaten', $kabupaten->nama_kabupaten) }}" required />
                    </div>
                    <button type="submit" class="btn btn-primary me-2">Simpan</button>
                    <a href="{{ route('kabupaten.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection


