@extends('layout.master')

@section('content')
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Detail Data Konsumsi</h6>
                    <div class="mb-3">
                        <label class="form-label">Pengajuan:</label>
                        <p>{{ $konsumsi->pengajuan }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pemesan:</label>
                        <p>{{ $konsumsi->pemesan }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenis Acara:</label>
                        <p>{{ $konsumsi->jenis_acara ?? '-' }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Uraian Acara:</label>
                        <p>{{ $konsumsi->uraian_acara ?? '-' }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Rincian Makanan:</label>
                        <p>{{ $konsumsi->rincian_makanan ?? '-' }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Acara:</label>
                        <p>{{ $konsumsi->rincian_makanan ?? '-' }}</p>
                    </div>
                    <a href="{{ route('konsumsi.edit', $konsumsi->id) }}" class="btn btn-primary">Edit</a>
                    <a href="{{ route('konsumsi.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </div>
@endsection