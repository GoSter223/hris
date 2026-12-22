@extends('layout.master')

@section('content')
<nav class="page-breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('pemberhentian.index') }}">Pemberhentian</a></li>
        <li class="breadcrumb-item active" aria-current="page">Ubah</li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title">Ubah Pemberhentian</h6>
                @include('components.alert')
                <form action="{{ route('pemberhentian.update', $r->id) }}" method="POST" class="forms-sample">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">NIP / Nama</label>
                                <input type="text" class="form-control" value="{{ $r->nip }} - {{ $r->nama }}" readonly />
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Tanggal Berhenti<span class="text-danger">*</span></label>
                                <input type="date" name="tgl_berhenti" class="form-control" value="{{ old('tgl_berhenti', optional($r->tgl_berhenti)->format('Y-m-d')) }}" required />
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Tahun Pemberhentian</label>
                                <input type="number" name="tahun_pemberhentian" class="form-control" value="{{ old('tahun_pemberhentian', $r->tahun_pemberhentian) }}" />
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">PHDP Terakhir</label>
                                <input type="text" name="phdp_terakhir" class="form-control" value="{{ old('phdp_terakhir', $r->phdp_terakhir) }}" />
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">DPLK/Dapen</label>
                                <select name="jenis_dplk_id" class="form-select">
                                    <option value="">-- Pilih --</option>
                                    @foreach($jenisDplk as $jd)
                                        <option value="{{ $jd->id }}" {{ old('jenis_dplk_id', $r->jenis_dplk_id) == $jd->id ? 'selected' : '' }}>{{ $jd->kode }} - {{ $jd->jenis_dplk }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">No Peserta</label>
                                <input type="text" name="no_peserta" class="form-control" value="{{ old('no_peserta', $r->no_peserta) }}" />
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Alasan Berhenti<span class="text-danger">*</span></label>
                                <select name="alasan_berhenti_id" class="form-select" required>
                                    <option value="" disabled>-- Pilih --</option>
                                    @foreach($alasan as $a)
                                        <option value="{{ $a->id }}" {{ old('alasan_berhenti_id', $r->alasan_berhenti_id) == $a->id ? 'selected' : '' }}>{{ $a->kode }} - {{ $a->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-12 mt-2">
                            <button type="submit" class="btn btn-primary me-2">Simpan</button>
                            <a href="{{ route('pemberhentian.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection


