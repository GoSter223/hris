@extends('layout.master')

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/datatables-net/dataTables.bootstrap4.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/datatables-net-bs4/dataTables.bootstrap4.css') }}" rel="stylesheet" />
@endpush

@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Data Kota</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Data Kota</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @if (Auth::user()->hasAccessToMenu('data-pegawai', 'create') || Auth::user()->role === 'administrator')
                <a href="{{ route('masterKota.create') }}" class="btn btn-info btn-icon-text mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="plus"></i>
                    Tambah Kota
                </a>
            @endif
        </div>
    </div>

    @include('components.alert')

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Daftar Kota</h6>
                    <div class="table-responsive">
                        <table id="dataTableExample" class="table table-striped table-bordered" style="width:100%">
                            <thead class="thead-dark">
                                <tr>
                                    {{-- Hapus class w-[100px] dari sini --}}
                                    <th>Aksi</th>
                                    <th>Nama Kota</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($masterKota as $i => $data)
                                    <tr>
                                        {{-- Kolom Aksi --}}
                                        <td>
                                            <a href="{{ route('masterKota.edit', $data->id) }}"
                                                class="btn btn-warning btn-sm">Edit</a>
                                            <form action="{{ route('masterKota.destroy', $data->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</button>
                                            </form>
                                        </td>
                                        {{-- Kolom Nama Kota --}}
                                        <td>{{ $data->nama_kota }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center py-4">
                                            <div class="text-muted">
                                                <i data-feather="inbox" class="mb-2"
                                                    style="width: 48px; height: 48px;"></i>
                                                <p class="mb-0">Tidak ada data Kota</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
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
    <script>
        $(document).ready(function() {
            $('#dataTableExample').DataTable({
                "pageLength": 25,
                "lengthMenu": [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, "Semua"]
                ],
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
                },
                "responsive": true,
                "order": [
                    [1, "asc"] // Urutkan berdasarkan Nama Kota (indeks 1)
                ],
                "columnDefs": [{
                        "targets": 0, // Targetkan kolom pertama (Aksi)
                        "orderable": false, // Jangan bisa di-sort
                        "width": "120px", // Atur lebar tetap, misal: 120px
                        "className": "text-center" // Buat konten di dalam sel rata tengah
                    },
                    {
                        "targets": 1, // Targetkan kolom kedua (Nama Kota)
                        "className": "text-left" // Opsional: buat rata kiri agar lebih rapi
                    }
                ]
            });
        });
    </script>
@endpush
