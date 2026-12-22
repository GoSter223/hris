@extends('layout.master')

@push('plugin-styles')
<link href="{{ asset('assets/plugins/datatables-net/dataTables.bootstrap4.css') }}" rel="stylesheet" />
@endpush

@section('content')
<nav class="page-breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Dashboard</a></li>
        <li class="breadcrumb-item active" aria-current="page">Personal Data</li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
    <div>
        <h4 class="mb-3 mb-md-0">Personal Data</h4>
        <p class="text-muted small mb-0"><i class="fas fa-info-circle"></i> Data lengkap pegawai ada di file sql</p>
    </div>
    <div class="d-flex align-items-center flex-wrap text-nowrap">
        <a href="{{ route('personal-data.create') }}" class="btn btn-info btn-icon-text mb-2 mb-md-0">
            <i class="btn-icon-prepend" data-feather="plus"></i>
            Tambah Data
        </a>
    </div>
</div>

@include('components.alert')

<style>
    .table-scroll-wrapper {
        width: 100%;
        overflow-x: visible; /* prevent double horizontal scroll with DataTables scrollX */
    }
    table.personal-data-table th,
    table.personal-data-table td { white-space: nowrap; }
</style>

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title">Daftar Personal Data</h6>
                <div class="table-scroll-wrapper">
                    <table id="dataTableExample" class="table personal-data-table">
                        <thead>
                            <tr>
                                <th class="col-action">Aksi</th>
                                <th class="col-noinduk">NIP</th>
                                <th class="col-nama">Nama Lengkap</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Tgl Masuk</th>
                                <th>Tgl CAPEG</th>
                                <th>Tgl Tetap</th>
                                <th>Title</th>
                                <th>Gelar Depan</th>
                                <th>Gelar Belakang</th>
                                <th>Know As</th>
                                <th>Tempat Lahir</th>
                                <th>Tgl Lahir</th>
                                <th>Jenis Kelamin</th>
                                <th>Agama</th>
                                <th>Status Nikah</th>
                                <th>Tgl Nikah</th>
                                <th>Warganegara</th>
                                <th>Gol Darah</th>
                                <th>Suku</th>
                                <th>Telepon Utama</th>
                                <th>Bank Payroll</th>
                                <th>No Rek Payroll</th>
                                <th>Atas Nama</th>
                            </tr>
                        </thead>
                        <tbody>
                            @isset($data)
                                @foreach ($data as $item)
                                <tr>
                                    <td class="col-action">
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('personal-data.edit', $item->id) }}" class="btn btn-sm btn-primary btn-icon" title="Edit"><i data-feather="edit"></i></a>
                                            <form action="{{ route('personal-data.destroy', $item->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger btn-icon" title="Hapus"><i data-feather="trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                    <td class="col-noinduk">{{ $item->nip ?? '' }}</td>
                                    <td class="col-nama">{{ $item->nama_lengkap ?? '' }}</td>
                                    <td>{{ $item->start_date ?? '' }}</td>
                                    <td>{{ $item->end_date ?? '' }}</td>
                                    <td>{{ $item->tgl_masuk ?? '' }}</td>
                                    <td>{{ $item->tgl_capeg ?? '' }}</td>
                                    <td>{{ $item->tgl_tetap ?? '' }}</td>
                                    <td>{{ $item->title ?? '' }}</td>
                                    <td>{{ $item->gelar_depan ?? '' }}</td>
                                    <td>{{ $item->gelar_belakang ?? '' }}</td>
                                    <td>{{ $item->know_as ?? '' }}</td>
                                    <td>{{ $item->tempat_lahir ?? '' }}</td>
                                    <td>{{ $item->tgl_lahir ?? '' }}</td>
                                    <td>{{ $item->jenis_kelamin ?? '' }}</td>
                                    <td>{{ $item->id_agama ?? '' }}</td>
                                    <td>{{ $item->status_nikah ?? '' }}</td>
                                    <td>{{ $item->tgl_nikah ?? '' }}</td>
                                    <td>{{ $item->status_warganegara ?? '' }}</td>
                                    <td>{{ $item->gol_darah ?? '' }}</td>
                                    <td>{{ $item->suku ?? '' }}</td>
                                    <td>{{ $item->telepon_utama ?? '' }}</td>
                                    <td>{{ $item->bank_payroll ?? '' }}</td>
                                    <td>{{ $item->no_rek_payroll ?? '' }}</td>
                                    <td>{{ $item->an_payroll ?? '' }}</td>
                                </tr>
                                @endforeach
                            @endisset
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
    // Initialize Feather icons
    if (typeof feather !== 'undefined') {
      feather.replace();
    }
    
    var $tbl = $('#dataTableExample');
    if (!$.fn.DataTable.isDataTable($tbl)) {
      $tbl.DataTable({
        scrollX: true,
        autoWidth: false,
        drawCallback: function(settings) {
          // Re-initialize Feather icons after table redraw
          if (typeof feather !== 'undefined') {
            feather.replace();
          }
        }
      });
    }
  });
  </script>
@endpush


