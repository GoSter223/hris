@extends('layout.master')

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/datatables-net/dataTables.bootstrap4.css') }}" rel="stylesheet" />
    <style>
        #dataTableExample thead th {
            white-space: nowrap;
        }
        #dataTableExample tbody td {
            white-space: nowrap;
        }
    </style>
@endpush

@section('content')
<nav class="page-breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ url('#') }}">Pegawai</a></li>
        <li class="breadcrumb-item active" aria-current="page">Data Pegawai</li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
    <div>
        <h4 class="mb-3 mb-md-0">Data Pegawai</h4>
        <p class="text-muted small mb-0"><i class="fas fa-info-circle"></i> Data lengkap pegawai ada di file sql</p>
    </div>
    <div class="d-flex align-items-center flex-wrap text-nowrap">
        @if (Auth::user()->role === 'operator' || Auth::user()->role === 'administrator')
            <a href="{{ route('pegawai.data-pegawai.create') }}" class="btn btn-primary btn-icon-text mb-2 mb-md-0 mr-2">
                <i class="btn-icon-prepend" data-feather="plus"></i>
                Tambah Data
            </a>
            <a href="{{ route('pegawai.data-pegawai.download-template') }}" class="btn btn-info btn-icon-text mb-2 mb-md-0 mr-2">
                <i class="btn-icon-prepend" data-feather="download-cloud"></i>
                Download Template
            </a>
            <button type="button" class="btn btn-warning btn-icon-text mb-2 mb-md-0" data-toggle="modal" data-target="#uploadTemplateModal">
                <i class="btn-icon-prepend" data-feather="upload-cloud"></i>
                Upload Template
            </button>
        @endif
    </div>
</div>

@include('components.alert')

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title">Daftar Pegawai</h6>
                
                {{-- Form Pencarian --}}
                <form action="{{ route('pegawai.data-pegawai.index') }}" method="GET" class="mb-4">
                    <div class="form-row align-items-end">
                        <div class="col-md-4 mb-2 mb-md-0">
                            <label for="search" class="sr-only">Cari</label>
                            <input type="text" name="search" id="search" class="form-control" placeholder="Cari nip atau Nama Pegawai..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary btn-block">Cari</button>
                            @if(request('search'))
                                <a href="{{ route('pegawai.data-pegawai.index') }}" class="btn btn-secondary btn-block mt-2">Reset</a>
                            @endif
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table id="dataTableExample" class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Aksi</th>
                                <th>nip</th>
                                <th>Nama</th>
                                <th>Jenis</th>
                                <th>Jenis Mutasi</th>
                                <th>Akses Device</th>
                                <th>T.T.L.</th>
                                <th>Jabatan</th>
                                <th>Penempatan</th>
                                <th>Grade</th>
                                <th>Pendidikan</th>
                                <th>Jurusan</th>
                                <th>Bank</th>
                                <th>No Rekening</th>
                                <th>Atas Nama</th>
                                <th>Tgl.Masuk</th>
                                <th>Tgl.Capeg</th>
                                <th>Tgl.Pegawai</th>
                                <th>Project</th>
                                <th>Email 1</th>
                                <th>Email 2</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($dataPegawai as $data)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="d-flex justify-content-center">
                                            <a href="{{ route('pegawai.data-pegawai.show', $data->id) }}" class="btn btn-sm btn-info btn-icon mr-1">
                                                <i data-feather="eye"></i>
                                            </a>
                                            <a href="{{ route('pegawai.data-pegawai.edit', $data->id) }}" class="btn btn-sm btn-primary btn-icon mr-1">
                                                <i data-feather="edit"></i>
                                            </a>
                                            <form action="{{ route('pegawai.data-pegawai.destroy', $data->id) }}" style="display:inline;" method="POST" onsubmit="return confirm('Yakin hapus data ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger btn-icon">
                                                    <i data-feather="trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                    <td>{{ $data->nip }}</td>
                                    <td>{{ $data->nama_pegawai }}</td>
                                    <td>{{ $data->jenis_pegawai ?? '-' }}</td>
                                    <td>{{ $data->jenis_mutasi ?? '-' }}</td>
                                    <td>{{ $data->akses_device ?? '-' }}</td>
                                    <td>{{ $data->tempat_lahir ?? '-' }}, {{ $data->tanggal_lahir ? $data->tanggal_lahir->format('d-m-Y') : '-' }}</td>
                                    <td>{{ $data->jabatan ?? '-' }}</td>
                                    <td>{{ $data->penempatan ?? '-' }}</td>
                                    <td>{{ $data->grade ?? '-' }}</td>
                                    <td>{{ $data->pendidikan ?? '-' }}</td>
                                    <td>{{ $data->jurusan ?? '-' }}</td>
                                    <td>{{ $data->bank ?? '-' }}</td>
                                    <td>{{ $data->no_rekening ?? '-' }}</td>
                                    <td>{{ $data->atas_nama ?? '-' }}</td>
                                    <td>{{ $data->tgl_masuk ? $data->tgl_masuk->format('d-m-Y') : '-' }}</td>
                                    <td>{{ $data->tgl_capeg ? $data->tgl_capeg->format('d-m-Y') : '-' }}</td>
                                    <td>{{ $data->tgl_pegawai ? $data->tgl_pegawai->format('d-m-Y') : '-' }}</td>
                                    <td>{{ $data->project ?? '-' }}</td>
                                    <td>{{ $data->email1 ?? '-' }}</td>
                                    <td>{{ $data->email2 ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="22" class="text-center">Tidak ada data Pegawai yang ditemukan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{-- Pagination Laravel --}}
                <div class="mt-3">
                    {{ $dataPegawai->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Upload Template Modal --}}
<div class="modal fade" id="uploadTemplateModal" tabindex="-1" role="dialog" aria-labelledby="uploadTemplateModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="uploadTemplateModalLabel">Upload Template Data Pegawai</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            {{-- Form untuk upload file Excel --}}
            <form action="{{ route('pegawai.data-pegawai.upload-template') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="file">Pilih File Excel (.xlsx, .xls)</label>
                        <input type="file" name="file" id="file" class="form-control-file" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('plugin-scripts')
    <script src="{{ asset('assets/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/datatables-net/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('assets/plugins/datatables-net-bs4/dataTables.bootstrap4.js') }}"></script>
@endpush

@push('custom-scripts')
    <script src="{{ asset('assets/js/data-table.js') }}"></script>
    <script>
        if (typeof feather !== 'undefined') {
            feather.replace();
        }

        $(function() {
            // DataTables initialization
            if ($.fn.DataTable.isDataTable('#dataTableExample')) {
                $('#dataTableExample').DataTable().destroy();
            }
            $('#dataTableExample').DataTable({
                "paging": false,
                "info": false,
                "searching": false,
                "ordering": true,
                "aLengthMenu": [
                    [10, 30, 50, -1],
                    [10, 30, 50, "All"]
                ],
                "iDisplayLength": 10,
                "language": {
                    search: ""
                }
            });
        });
    </script>
@endpush
