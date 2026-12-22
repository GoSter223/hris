@extends('layout.master')

@section('content')
    <div class="container mt-4">
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('proses-payroll.index') }}">Proses Payroll</a></li>
                <li class="breadcrumb-item active" aria-current="page">Lihat Slip Gaji</li>
            </ol>
        </nav>

        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Slip Gaji Pegawai: {{ $prosesPayroll->nama }} (NIP:
                            {{ $prosesPayroll->nip }})</h4>
                        <p class="card-description">Slip Gaji untuk periode
                            {{ $prosesPayroll->bulan }}/{{ $prosesPayroll->tahun }}</p>

                        @if ($prosesPayroll->slip_gaji_path)
                            <div class="embed-responsive embed-responsive-16by9" style="height: 800px;">
                                <iframe class="embed-responsive-item"
                                    src="{{ asset('storage/' . $prosesPayroll->slip_gaji_path) }}" frameborder="0"></iframe>
                            </div>
                            <p class="mt-3 text-muted">Jika PDF tidak muncul, pastikan file tersedia dan path-nya benar.</p>
                        @else
                            <div class="alert alert-warning" role="alert">
                                File slip gaji tidak ditemukan untuk pegawai ini.
                            </div>
                        @endif

                        <hr class="my-4">
                        <div class="d-flex justify-content-end">
                            <a href="{{ route('proses-payroll.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
