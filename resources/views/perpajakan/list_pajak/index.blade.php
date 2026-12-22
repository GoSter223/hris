@extends('layout.master')

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/datatables-net/dataTables.bootstrap4.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/datatables-net-bs4/dataTables.bootstrap4.css') }}" rel="stylesheet" />
@endpush

@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">List Pajak</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Data List Pajak</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @if (Auth::user()->hasAccessToMenu('data-pegawai', 'create') || Auth::user()->role === 'administrator')
                <a href="{{ route('listPajak.create') }}" class="btn btn-info btn-icon-text mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="plus"></i>
                    Tambah Data
                </a>
            @endif
        </div>
    </div>

    @include('components.alert')

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Daftar List Pajak</h6>
                    <div class="table-responsive">
                        <table id="dataTableExample" class="table table-striped table-bordered">
                            <thead class="thead-dark">
                                <tr>
                                    <th class="border border-gray-300 px-2 py-1">Aksi</th>
                                    <th class="border border-gray-300 px-2 py-1">NIP</th>
                                    <th class="border border-gray-300 px-2 py-1">Nama</th>
                                    <th class="border border-gray-300 px-2 py-1">Jabatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($listPajak as $i => $data)
                                    <tr>
                                        <td class="border border-gray-300 px-2 py-1">
                                            @if (Auth::user()->hasAccessToMenu('data-pegawai', 'delete') || Auth::user()->role === 'administrator')
                                                <form action="{{ route('listPajak.destroy', $data->id) }}" method="POST"
                                                    class="d-inline"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                    @csrf
                                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                                        <i data-feather="trash" class="icon-sm"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                        <td class="border border-gray-300 px-2 py-1">
                                            {{ $data->dataPegawai->nip ?? 'N/A' }}</td>
                                        <td class="border border-gray-300 px-2 py-1">
                                            {{ $data->dataPegawai->nama_pegawai ?? 'N/A' }}
                                        </td>
                                        <td class="border border-gray-300 px-2 py-1">
                                            {{ $data->dataPegawai->jabatan ?? 'N/A' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="21" class="text-center py-4">
                                            <div class="text-muted">
                                                <i data-feather="inbox" class="mb-2"
                                                    style="width: 48px; height: 48px;"></i>
                                                <p class="mb-0">Tidak ada data List Pajak</p>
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
                "scrollX": true,
                "scrollY": "60vh",
                "scrollCollapse": true,
                "responsive": true,
                "order": [
                    [2, "asc"]
                ], // Sort by nama column
                "columnDefs": [{
                        "orderable": false,
                        "targets": 0
                    }, // Aksi column
                    {
                        "width": "120px",
                        "targets": 0
                    }, // Aksi column width
                    {
                        "width": "100px",
                        "targets": [3, 4, 5, 9, 11, 12, 13, 14, 15, 16, 17, 18]
                    }, // Fixed width for compact columns
                    {
                        "width": "80px",
                        "targets": [2, 6, 7, 8, 10, 19, 20]
                    } // Smaller width for other columns
                ]
            });
        });
    </script>
@endpush
