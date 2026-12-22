@extends('layout.master')

@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('pegawai.index') }}">Data Pegawai</a></li>
            <li class="breadcrumb-item active" aria-current="page">Detail</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Detail Data Pegawai</h6>
                    
                    <!-- Informasi Dasar -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h6 class="text-primary mb-3">Informasi Dasar</h6>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Nama:</label>
                            <p class="mb-0">{{ $pegawai->nama }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">nip:</label>
                            <p class="mb-0">{{ $pegawai->nip ?? '-' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Email:</label>
                            <p class="mb-0">
                                @if($pegawai->email)
                                    <a href="mailto:{{ $pegawai->email }}" class="text-primary">{{ $pegawai->email }}</a>
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Telepon:</label>
                            <p class="mb-0">{{ $pegawai->phone ?? '-' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Jenis:</label>
                            <p class="mb-0">
                                @if($pegawai->jenis)
                                    <span class="badge badge-info">{{ $pegawai->jenis }}</span>
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Jenis Mutasi:</label>
                            <p class="mb-0">{{ $pegawai->jenis_mutasi ?? '-' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Akses:</label>
                            <p class="mb-0">
                                @if($pegawai->akses)
                                    <span class="badge badge-success">{{ $pegawai->akses }}</span>
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">T T L:</label>
                            <p class="mb-0">{{ $pegawai->ttl ?? '-' }}</p>
                        </div>
                    </div>

                    <!-- Informasi Jabatan -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h6 class="text-primary mb-3">Informasi Jabatan</h6>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Jabatan:</label>
                            <p class="mb-0">{{ $pegawai->jabatan ?? '-' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Penempatan:</label>
                            <p class="mb-0">{{ $pegawai->penempatan ?? '-' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Grade:</label>
                            <p class="mb-0">
                                @if($pegawai->grade)
                                    <span class="badge badge-warning">{{ $pegawai->grade }}</span>
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Project:</label>
                            <p class="mb-0">{{ $pegawai->project ?? '-' }}</p>
                        </div>
                    </div>

                    <!-- Informasi Pendidikan -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h6 class="text-primary mb-3">Informasi Pendidikan</h6>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Pendidikan:</label>
                            <p class="mb-0">{{ $pegawai->pendidikan ?? '-' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Jurusan:</label>
                            <p class="mb-0">{{ $pegawai->jurusan ?? '-' }}</p>
                        </div>
                    </div>

                    <!-- Informasi Bank -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h6 class="text-primary mb-3">Informasi Bank</h6>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="fw-bold">Bank:</label>
                            <p class="mb-0">{{ $pegawai->bank ?? '-' }}</p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="fw-bold">No Rekening:</label>
                            <p class="mb-0">{{ $pegawai->no_rekening ?? '-' }}</p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="fw-bold">Atas Nama:</label>
                            <p class="mb-0">{{ $pegawai->atas_nama ?? '-' }}</p>
                        </div>
                    </div>

                    <!-- Informasi Tanggal -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h6 class="text-primary mb-3">Informasi Tanggal</h6>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="fw-bold">Tanggal Masuk:</label>
                            <p class="mb-0">
                                @if($pegawai->tanggal_masuk)
                                    {{ $pegawai->tanggal_masuk->format('d M Y') }}
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="fw-bold">Tanggal Capeg:</label>
                            <p class="mb-0">
                                @if($pegawai->tanggal_capeg)
                                    {{ $pegawai->tanggal_capeg->format('d M Y') }}
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="fw-bold">Tanggal Pegawai:</label>
                            <p class="mb-0">
                                @if($pegawai->tanggal_pegawai)
                                    {{ $pegawai->tanggal_pegawai->format('d M Y') }}
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Tanggal Bergabung:</label>
                            <p class="mb-0">
                                @if($pegawai->tanggal_bergabung)
                                    {{ $pegawai->tanggal_bergabung->format('d M Y') }}
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Status Kepegawaian:</label>
                            <p class="mb-0">
                                @if($pegawai->status_kepegawaian)
                                    <span class="badge badge-{{ $pegawai->status_kepegawaian == 'Aktif' ? 'success' : ($pegawai->status_kepegawaian == 'Non-Aktif' ? 'danger' : 'warning') }}">
                                        {{ $pegawai->status_kepegawaian }}
                                    </span>
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                    </div>

                    <!-- Email Tambahan -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h6 class="text-primary mb-3">Email Tambahan</h6>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Email 1:</label>
                            <p class="mb-0">
                                @if($pegawai->email_1)
                                    <a href="mailto:{{ $pegawai->email_1 }}" class="text-primary">{{ $pegawai->email_1 }}</a>
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Email 2:</label>
                            <p class="mb-0">
                                @if($pegawai->email_2)
                                    <a href="mailto:{{ $pegawai->email_2 }}" class="text-primary">{{ $pegawai->email_2 }}</a>
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                    </div>

                    <!-- Alamat -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h6 class="text-primary mb-3">Alamat</h6>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="fw-bold">Alamat Lengkap:</label>
                            <p class="mb-0">{{ $pegawai->address ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="mt-4">
                        @if (Auth::user()->hasAccessToMenu('data-pegawai', 'update') || Auth::user()->role === 'administrator')
                            <a href="{{ route('pegawai.edit', $pegawai->id) }}" class="btn btn-warning me-2">
                                <i data-feather="edit" class="me-1"></i>
                                Edit
                            </a>
                        @endif
                        <a href="{{ route('pegawai.index') }}" class="btn btn-secondary">
                            <i data-feather="arrow-left" class="me-1"></i>
                            Kembali ke Daftar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
