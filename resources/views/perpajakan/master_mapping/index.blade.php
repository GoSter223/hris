@extends('layout.master')

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/datatables-net/dataTables.bootstrap4.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/datatables-net-bs4/dataTables.bootstrap4.css') }}" rel="stylesheet" />
@endpush

@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Data Master Mapping</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Data Master Mapping</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            {{-- @if (Auth::user()->hasAccessToMenu('data-pegawai', 'create') || Auth::user()->role === 'administrator')
                <a href="#" class="btn btn-info btn-icon-text mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="plus"></i>
                    Tambah Master Mapping
                </a>
            @endif --}}
        </div>
    </div>

    @include('components.alert')

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Daftar Master Mapping</h6>
                    <div class="table-responsive">
                        <table id="dataTableExample" class="table table-striped table-bordered">
                            <thead class="thead-dark">
                                <tr>
                                    <th class="border border-gray-300 px-2 py-1">Aksi</th>
                                    <th class="border border-gray-300 px-2 py-1">Kolom</th>
                                    <th class="border border-gray-300 px-2 py-1">Kode Akun</th>
                                    <th class="border border-gray-300 px-2 py-1">Uraian</th>
                                    <th class="border border-gray-300 px-2 py-1">Item No</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($masterMapping as $i => $data)
                                    <tr>
                                        <td class="border border-gray-300 px-2 py-1 text-center d-flex gap-2">
                                            <a href="{{ route('masterMapping.edit', $data->id) }}"
                                                class="btn btn-sm btn-warning">Edit</a>
                                            <form action="{{ route('masterMapping.destroy', $data->id) }}"
                                                onsubmit="return confirm('Are you sure you want to delete this item?');"
                                                method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                            </form>
                                        </td>
                                        <td class="border border-gray-300 px-2 py-1">{{ $data->kolom }}</td>
                                        <td class="border border-gray-300 px-2 py-1">{{ $data->kode_akun }}</td>
                                        <td class="border border-gray-300 px-2 py-1">{{ $data->uraian }}</td>
                                        <td class="border border-gray-300 px-2 py-1">{{ $data->item_no ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="21" class="text-center py-4">
                                            <div class="text-muted">
                                                <i data-feather="inbox" class="mb-2"
                                                    style="width: 48px; height: 48px;"></i>
                                                <p class="mb-0">Tidak ada data Master Mapping</p>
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
