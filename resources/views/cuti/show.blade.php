@extends('layout.master')

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/datatables-net/dataTables.bootstrap4.css') }}" rel="stylesheet" />
@endpush

@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('cuti.index') }}">Data Cuti</a></li>
            <li class="breadcrumb-item active" aria-current="page">Detail Cuti</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Detail Pengajuan Cuti</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            <a href="{{ route('cuti.index') }}" class="btn btn-outline-primary btn-icon-text me-2 mb-2 mb-md-0">
                <i class="btn-icon-prepend" data-feather="arrow-left"></i>
                Kembali
            </a>
            
            @if($cuti->status == 'pending' && (Auth::user()->nip == $cuti->nip || Auth::user()->role == 'administrator'))
                <a href="{{ route('cuti.edit', $cuti->id) }}" class="btn btn-warning btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="edit"></i>
                    Edit
                </a>
            @endif
        </div>
    </div>

    @include('components.alert')

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Informasi Cuti</h6>
                    
                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <h6 class="mb-0">NIP</h6>
                        </div>
                        <div class="col-sm-9 text-secondary">
                            {{ $cuti->nip }}
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <h6 class="mb-0">Nama Pegawai</h6>
                        </div>
                        <div class="col-sm-9 text-secondary">
                            {{ $cuti->user->name ?? 'Tidak ditemukan' }}
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <h6 class="mb-0">Jenis Cuti</h6>
                        </div>
                        <div class="col-sm-9 text-secondary">
                            {{ $cuti->jenis_cuti }}
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <h6 class="mb-0">Tanggal Mulai</h6>
                        </div>
                        <div class="col-sm-9 text-secondary">
                            {{ \Carbon\Carbon::parse($cuti->tgl_awal)->format('d F Y') }}
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <h6 class="mb-0">Tanggal Selesai</h6>
                        </div>
                        <div class="col-sm-9 text-secondary">
                            {{ \Carbon\Carbon::parse($cuti->tgl_akhir)->format('d F Y') }}
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <h6 class="mb-0">Durasi</h6>
                        </div>
                        <div class="col-sm-9 text-secondary">
                            {{ $cuti->hari }} hari
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <h6 class="mb-0">Alasan</h6>
                        </div>
                        <div class="col-sm-9 text-secondary">
                            {{ $cuti->keperluan_cuti }}
                        </div>
                    </div>

                    @if($cuti->alamat)
                        <div class="row mb-3">
                            <div class="col-sm-3">
                                <h6 class="mb-0">Alamat Selama Cuti</h6>
                            </div>
                            <div class="col-sm-9 text-secondary">
                                {{ $cuti->alamat }}
                            </div>
                        </div>
                    @endif

                    @if($cuti->telepon)
                        <div class="row mb-3">
                            <div class="col-sm-3">
                                <h6 class="mb-0">Telepon</h6>
                            </div>
                            <div class="col-sm-9 text-secondary">
                                {{ $cuti->telepon }}
                            </div>
                        </div>
                    @endif

                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <h6 class="mb-0">Tanggal Pengajuan</h6>
                        </div>
                        <div class="col-sm-9 text-secondary">
                            {{ \Carbon\Carbon::parse($cuti->tgl_pengajuan)->format('d F Y H:i') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Status Pengajuan</h6>
                    
                    <div class="mb-3">
                        <label class="form-label">Status Saat Ini</label>
                        <div>
                            @php
                                $overallStatus = 'pending';
                                if ($cuti->approve1 == '1' || $cuti->approve2 == '1') {
                                    $overallStatus = 'rejected';
                                } elseif ($cuti->approve1 == '2' && $cuti->approve2 == '2') {
                                    $overallStatus = 'approved';
                                } elseif ($cuti->approve1 == '2' && $cuti->approve2 == '0') {
                                    $overallStatus = 'partial_approved';
                                }
                            @endphp
                            
                            @if($overallStatus == 'pending')
                                <span class="badge bg-warning text-dark fs-6">Menunggu Persetujuan</span>
                            @elseif($overallStatus == 'approved')
                                <span class="badge bg-success fs-6">Disetujui</span>
                            @elseif($overallStatus == 'rejected')
                                <span class="badge bg-danger fs-6">Ditolak</span>
                            @elseif($overallStatus == 'partial_approved')
                                <span class="badge bg-info text-dark fs-6">Sebagian Disetujui</span>
                            @endif
                        </div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">
                            <strong>Diajukan:</strong> {{ \Carbon\Carbon::parse($cuti->tgl_pengajuan)->format('d F Y H:i') }}<br>
                            <strong>Status:</strong> 
                            @if($overallStatus == 'pending')
                                Menunggu review
                            @elseif($overallStatus == 'approved')
                                Pengajuan telah disetujui
                            @elseif($overallStatus == 'rejected')
                                Pengajuan ditolak
                            @endif
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('plugin-scripts')
    <script src="{{ asset('assets/plugins/datatables-net/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('assets/plugins/datatables-net-bs4/dataTables.bootstrap4.js') }}"></script>
@endpush

@push('custom-scripts')
    <script>
        // Initialize feather icons
        feather.replace();
    </script>
@endpush
