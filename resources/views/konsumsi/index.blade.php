@extends('layout.master')

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/datatables-net/dataTables.bootstrap4.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/datatables-net-bs4/dataTables.bootstrap4.css') }}" rel="stylesheet" />
@endpush

@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Data Konsumsi</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Data Konsumsi</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @if (Auth::user()->hasAccessToMenu('data-konsumsi', 'create') || Auth::user()->role === 'administrator')
                <a href="{{ route('konsumsi.create') }}" class="btn btn-info btn-icon-text mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="plus"></i>
                    Tambah Konsumsi
                </a>
            @endif
        </div>
    </div>

    @include('components.alert')

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Daftar Konsumsi</h6>
                    <div class="table-responsive">
                        <table id="dataTableExample" class="table table-striped table-bordered w-100">
                            <thead class="thead-dark">
                                <tr>
                                    <th width="80">Aksi</th>
                                    <th width="50">No</th>
                                    <th>Pengajuan</th>
                                    <th>Pemesan</th>
                                    <th>Jenis Acara</th>
                                    <th>Uraian Acara</th>
                                    <th>Rincian Makanan</th>
                                    <th>Tanggal Acara</th>
                                    <th>Approval 1</th>
                                    <th>Approval 2</th>
                                    <th>Approval 3</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($konsumsi as $data)
                                    <tr>
                                        <td>
                                            <div class="btn-group" role="group">
                                                @if (Auth::user()->hasAccessToMenu('data-konsumsi', 'update') || Auth::user()->role === 'administrator')
                                                    <a href="{{ route('konsumsi.edit', $data->id) }}" class="btn btn-sm btn-primary btn-icon" title="Edit">
                                                        <i data-feather="edit"></i>
                                                    </a>
                                                @endif
                                                @if (Auth::user()->hasAccessToMenu('data-konsumsi', 'delete') || Auth::user()->role === 'administrator')
                                                    <form action="{{ route('konsumsi.destroy', $data->id) }}" style="display:inline;" method="POST" onsubmit="return confirm('Yakin hapus data ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger btn-icon" title="Hapus">
                                                            <i data-feather="trash"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $data->pengajuan ?? '-' }}</td>
                                        <td><strong>{{ $data->pemesan }}</strong></td>
                                        <td>{{ $data->jenis_acara ?? '-' }}</td>
                                        <td>{{ $data->uraian_acara ?? '-' }}</td>
                                        <td>{{ $data->rincian_makanan ?? '-' }}</td>
                                        <td>{{$data->tanggal_acara?? '-'}}</td>
                                        <td>{{ $data->approval_1 ?? '-' }}</td>
                                        <td>{{ $data->approval_2 ?? '-' }}</td>
                                        <td>{{ $data->approval_3 ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="11" class="text-center py-4">
                                            <div class="text-muted">
                                                <i data-feather="inbox" class="mb-2" style="width: 48px; height: 48px;"></i>
                                                <p class="mb-0">Tidak ada data konsumsi</p>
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
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.bootstrap4.min.js"></script>
@endpush

@push('custom-scripts')
    <script>
        $(document).ready(function() {
            var dataTable = $('#dataTableExample').DataTable({
                "pageLength": 25,
                "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
                },
                "dom": '<"top"f>rt<"bottom"lp><"clear">', 
                "scrollX": true,
                "scrollCollapse": true,
                "order": [[1, "asc"]], 
                "columnDefs": [
                    { "orderable": false, "targets": 6 }, 
                    { "width": "120px", "targets": 6 } 
                ]
            });
        });
    </script>
@endpush