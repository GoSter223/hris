@extends('layout.master')

@section('content')
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Tambah Data Konsumsi</h6>
                    <form action="{{ route('konsumsi.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="pengajuan" class="form-label">Pengajuan</label>
                            <input type="text" name="pengajuan" class="form-control" id="pengajuan" required>
                        </div>
                        <div class="mb-3">
                            <label for="pemesan" class="form-label">Pemesan</label>
                            <input type="text" name="pemesan" class="form-control" id="pemesan" required>
                        </div>
                        <div class="mb-3">
                            <label for="jenis_acara" class="form-label">Jenis Acara</label>
                            <input type="text" name="jenis_acara" class="form-control" id="jenis_acara">
                        </div>
                        <div class="mb-3">
                            <label for="uraian_acara" class="form-label">Uraian Acara</label>
                            <textarea name="uraian_acara" class="form-control" id="uraian_acara" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="rincian_makanan" class="form-label">Rincian Makanan</label>
                            <textarea name="rincian_makanan" class="form-control" id="rincian_makanan" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="tanggal_acara" class="form-label">Tanggal Acara</label>
                            <input type="date" name="tanggal_acara" class="form-control" id="tanggal_acara" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="{{ route('konsumsi.index') }}" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection