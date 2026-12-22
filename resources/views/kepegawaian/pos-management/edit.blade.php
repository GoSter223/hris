@extends('layout.master')

@section('content')
<nav class="page-breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('pos-management.index') }}">POS Management</a></li>
        <li class="breadcrumb-item active" aria-current="page">Ubah</li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title">Ubah Data Position Management</h6>
                @include('components.alert')
                <form action="{{ route('pos-management.update', $r->id) }}" method="POST" class="forms-sample">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Kode Posisi</label>
                                <input type="text" name="kode_posisi" class="form-control" value="{{ old('kode_posisi', $r->kode_posisi) }}" required />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="Active" {{ old('status', $r->status) == 'Active' ? 'selected' : '' }}>Active</option>
                                    <option value="Inactive" {{ old('status', $r->status) == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Nama Posisi</label>
                                <input type="text" name="nama_posisi" class="form-control" value="{{ old('nama_posisi', $r->nama_posisi) }}" required />
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Start Date</label>
                                <input type="date" name="start_date" class="form-control" value="{{ old('start_date', optional($r->start_date)->format('Y-m-d')) }}" required />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">End Date</label>
                                <input type="date" name="end_date" class="form-control" value="{{ old('end_date', optional($r->end_date)->format('Y-m-d')) }}" required />
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">NIP</label>
                                <input type="text" name="nip" class="form-control" value="{{ old('nip', $r->nip) }}" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">FTK</label>
                                <input type="text" name="ftk" class="form-control" value="{{ old('ftk', $r->ftk) }}" />
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Job Key</label>
                                <input type="text" name="job_key" class="form-control" value="{{ old('job_key', $r->job_key) }}" />
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Job Level</label>
                                <input type="text" name="job_level" class="form-control" value="{{ old('job_level', $r->job_level) }}" />
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Posisi Kunci</label>
                                <select name="posisi_kunci_id" class="form-select">
                                    <option value="">-- Pilih --</option>
                                    @foreach($posisiKunci as $pk)
                                        <option value="{{ $pk->id }}" {{ old('posisi_kunci_id', $r->posisi_kunci_id) == $pk->id ? 'selected' : '' }}>{{ $pk->kode }} - {{ $pk->label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Kode Posisi Atasan Langsung</label>
                                <input type="text" name="kode_posisi_atasan_langsung" class="form-control" value="{{ old('kode_posisi_atasan_langsung', $r->kode_posisi_atasan_langsung) }}" />
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Nama Posisi Atasan Langsung</label>
                                <input type="text" name="nama_posisi_atasan_langsung" class="form-control" value="{{ old('nama_posisi_atasan_langsung', $r->nama_posisi_atasan_langsung) }}" />
                            </div>
                        </div>

                        <div class="col-md-12 mt-2">
                            <button type="submit" class="btn btn-primary me-2">Simpan</button>
                            <a href="{{ route('pos-management.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection


