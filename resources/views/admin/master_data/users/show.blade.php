@extends('layout.master')

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/@fortawesome/fontawesome-free/css/all.min.css') }}" rel="stylesheet" />
@endpush

@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.master_data.users.index') }}">User</a></li>
            <li class="breadcrumb-item active" aria-current="page">Detail User</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Detail User: {{ $user->name }}</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            <a href="{{ route('admin.master_data.users.edit', $user->id) }}" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                <i class="btn-icon-prepend" data-feather="edit"></i>
                Edit User
            </a>
            <a href="{{ route('admin.master_data.users.index') }}" class="btn btn-secondary btn-icon-text mb-2 mb-md-0">
                <i class="btn-icon-prepend" data-feather="arrow-left"></i>
                Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Informasi Detail Pengguna</h6>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Nama Lengkap:</strong>
                        </div>
                        <div class="col-md-8">
                            {{ $user->name }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>NIP:</strong>
                        </div>
                        <div class="col-md-8">
                            {{ $user->nip ?? '-' }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Username:</strong>
                        </div>
                        <div class="col-md-8">
                            {{ $user->username }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Email:</strong>
                        </div>
                        <div class="col-md-8">
                            {{ $user->email }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Telepon:</strong>
                        </div>
                        <div class="col-md-8">
                            {{ $user->phone ?? '-' }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Alamat:</strong>
                        </div>
                        <div class="col-md-8">
                            {{ $user->address ?? '-' }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Role:</strong>
                        </div>
                        <div class="col-md-8">
                            {{ ucfirst($user->role) }}
                        </div>
                    </div>
                     @if ($user->photo)
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <strong>Foto Profil:</strong>
                            </div>
                            <div class="col-md-8">
                                <img src="{{ Storage::url($user->photo) }}" alt="Foto Profil" class="img-thumbnail" style="max-width: 150px;">
                                
                            </div>
                        </div>
                    @endif
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Tempat, Tanggal Lahir:</strong>
                        </div>
                        <div class="col-md-8">
                            {{ $user->birthplace ?? '-' }}, {{ $user->birthdate ? $user->birthdate->format('d F Y') : '-' }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Jenis Kelamin:</strong>
                        </div>
                        <div class="col-md-8">
                            {{ $user->gender ?? '-' }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Jabatan:</strong>
                        </div>
                        <div class="col-md-8">
                            {{ $user->position ?? '-' }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Unit Pelaksana:</strong>
                        </div>
                        <div class="col-md-8">
                            {{ $user->unitPelaksana->nama_unit_pelaksana ?? '-' }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Dibuat Pada:</strong>
                        </div>
                        <div class="col-md-8">
                            {{ $user->created_at->format('d M Y, H:i:s') }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Diperbarui Pada:</strong>
                        </div>
                        <div class="col-md-8">
                            {{ $user->updated_at->format('d M Y, H:i:s') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('custom-scripts')
    <script>
        // Inisialisasi Feather icons jika belum diinisialisasi di layout master
        if (typeof feather !== 'undefined') {
            feather.replace();
        }
    </script>
@endpush
