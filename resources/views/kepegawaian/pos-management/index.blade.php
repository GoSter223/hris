@extends('layout.master')

@push('plugin-styles')
<link href="{{ asset('assets/plugins/datatables-net/dataTables.bootstrap4.css') }}" rel="stylesheet" />
@endpush

@section('content')
<nav class="page-breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Dashboard</a></li>
        <li class="breadcrumb-item active" aria-current="page">POS Management</li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
    <div>
        <h4 class="mb-3 mb-md-0">POS Management</h4>
    </div>
    <div class="d-flex align-items-center flex-wrap text-nowrap">
        <a href="{{ route('pos-management.create') }}" class="btn btn-info btn-icon-text mb-2 mb-md-0">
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
                <h6 class="card-title">Data POS Management</h6>
                <div class="table-responsive">
                    <table id="dataTableExample" class="table">
                        <thead>
                            <tr>
                                <th>Aksi</th>
                                <th>Kode Posisi</th>
                                <th>Nama Posisi</th>
                                <th>Status</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>NIP</th>
                                <th>Job Key</th>
                                <th>Job Level</th>
                                <th>FTK</th>
                                <th>Posisi Kunci</th>
                                <th>Kode Posisi Atasan Langsung</th>
                                <th>Nama Posisi Atasan Langsung</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $item)
                            <tr>
                                <td>
                                    <a href="{{ route('pos-management.edit', $item->id) }}" class="btn btn-sm btn-primary btn-icon" title="Edit"><i data-feather="edit"></i></a>
                                    <form action="{{ route('pos-management.destroy', $item->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger btn-icon" title="Hapus"><i data-feather="trash"></i></button>
                                    </form>
                                </td>
                                <td>{{ $item->kode_posisi }}</td>
                                <td>{{ $item->nama_posisi }}</td>
                                <td>{{ $item->status }}</td>
                                <td>{{ optional($item->start_date)->format('Y-m-d') }}</td>
                                <td>{{ optional($item->end_date)->format('Y-m-d') }}</td>
                                <td>{{ $item->nip }}</td>
                                <td>{{ $item->job_key }}</td>
                                <td>{{ $item->job_level }}</td>
                                <td>{{ $item->ftk }}</td>
                                <td>{{ $item->posisi_kunci }}</td>
                                <td>{{ $item->kode_posisi_atasan_langsung }}</td>
                                <td>{{ $item->nama_posisi_atasan_langsung }}</td>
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
<script src="{{ asset('assets/plugins/datatables-net/jquery.dataTables.js') }}"> </script>
<script src="{{ asset('assets/plugins/datatables-net-bs4/dataTables.bootstrap4.js') }}"> </script>
@endpush

@push('custom-scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    var $tbl = $('#dataTableExample');
    if (!$.fn.DataTable.isDataTable($tbl)) {
      $tbl.DataTable({ scrollX: true, autoWidth: false });
    }
  });
</script>
@endpush


