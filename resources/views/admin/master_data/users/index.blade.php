@extends('layout.master')

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/datatables-net/dataTables.bootstrap4.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/@fortawesome/fontawesome-free/css/all.min.css') }}" rel="stylesheet" />
@endpush

@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">User (Master Data)</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Data User</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            <a href="{{ route('admin.master_data.users.create') }}" class="btn btn-info btn-icon-text mb-2 mb-md-0">
                <i class="btn-icon-prepend" data-feather="plus"></i>
                Tambah Data
            </a>
        </div>
    </div>

    @include('components.alert')

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Data User</h6>
                    <div class="table-responsive">
                        <table id="dataTableExample" class="table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>NIP</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Telepon</th>
                                    <th>Role</th>
                                    <th>Unit Pelaksana</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->nip }}</td>
                                        <td>{{ $user->username }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->phone ?? '-' }}</td>
                                        <td>{{ ucfirst($user->role) }}</td>
                                        <td>{{ $user->unitPelaksana->nama_unit_pelaksana ?? '-' }}</td>
                                        <td class="d-flex">
                                             <a href="{{ route('admin.master_data.users.show', $user->id) }}" class="btn btn-info btn-xs me-2 btn-icon mr1"> <i data-feather="eye"></i></a>
                                            <a href="{{ route('admin.master_data.users.edit', $user->id) }}" class="btn btn-primary btn-xs me-2 btn-icon mr1"> <i data-feather="edit"></i></a>
                                            <form action="{{ route('admin.master_data.users.destroy', $user->id) }}" method="POST" class="inline" style="cursor:pointer;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-xs btn-danger btn-icon mr-1" onclick="return confirm('Apakah Anda yakin ingin menghapus user ini?');">
                                                    <i data-feather="trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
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
    {{-- Pastikan file data-table.js Anda menginisialisasi DataTable --}}
    <script src="{{ asset('assets/js/data-table.js') }}"></script>
    <script>
        // Inisialisasi Feather icons jika belum diinisialisasi di layout master
        if (typeof feather !== 'undefined') {
            feather.replace();
        }
    </script>
@endpush
