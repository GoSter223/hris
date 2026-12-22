@extends('layout.master')

@push('plugin-styles')
<link href="{{ asset('assets/plugins/datatables-net/dataTables.bootstrap4.css') }}" rel="stylesheet" />
@endpush

@section('content')
<nav class="page-breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Dashboard</a></li>
        <li class="breadcrumb-item active" aria-current="page">Pemberhentian</li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
    <div>
        <h4 class="mb-3 mb-md-0">Pemberhentian</h4>
    </div>
    <div class="d-flex align-items-center flex-wrap text-nowrap">
        <a href="{{ route('pemberhentian.create') }}" class="btn btn-info btn-icon-text mb-2 mb-md-0">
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
                <h6 class="card-title">Data Pemberhentian</h6>
                <div class="table-responsive">
                    <table id="dataTableExample" class="table">
                        <thead>
                            <tr>
                                <th>Aksi</th>
                                <th>NIP</th>
                                <th>Nama</th>
                                <th>Person Grade</th>
                                <th>PHDP Terakhir</th>
                                <th>Agama</th>
                                <th>Jenis Kelamin</th>
                                <th>NIK</th>
                                <th>DPLK/Dapen</th>
                                <th>No Peserta</th>
                                <th>Tgl Lahir</th>
                                <th>Tgl Masuk</th>
                                <th>Tgl Capeg</th>
                                <th>Tgl Tetap</th>
                                <th>Tgl Berhenti</th>
                                <th>Tahun pemberhentian</th>
                                <th>Alasan Berhenti</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $row)
                            <tr>
                                <td>
                                    <a href="{{ route('pemberhentian.edit', $row->id) }}" class="btn btn-sm btn-primary btn-icon" title="Edit"><i data-feather="edit"></i></a>
                                    <form action="{{ route('pemberhentian.destroy', $row->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger btn-icon" title="Hapus"><i data-feather="trash"></i></button>
                                    </form>
                                </td>
                                <td>{{ $row->nip }}</td>
                                <td>{{ $row->nama }}</td>
                                <td>{{ $row->person_grade }}</td>
                                <td>{{ $row->phdp_terakhir }}</td>
                                <td>{{ $row->agama }}</td>
                                <td>{{ $row->jenis_kelamin }}</td>
                                <td>{{ $row->nik }}</td>
                                <td>{{ $row->dplk_dapen }}</td>
                                <td>{{ $row->no_peserta }}</td>
                                <td>{{ $row->tgl_lahir }}</td>
                                <td>{{ $row->tgl_masuk }}</td>
                                <td>{{ $row->tgl_capeg }}</td>
                                <td>{{ $row->tgl_tetap }}</td>
                                <td>{{ $row->tgl_berhenti }}</td>
                                <td>{{ $row->tahun_pemberhentian }}</td>
                                <td>{{ $row->alasan_berhenti }}</td>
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


