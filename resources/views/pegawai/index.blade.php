@extends('layout.master')

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/datatables-net/dataTables.bootstrap4.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/datatables-net-bs4/dataTables.bootstrap4.css') }}" rel="stylesheet" />
@endpush

@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Data Pegawai</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Data Pegawai</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @if (Auth::user()->hasAccessToMenu('data-pegawai', 'create') || Auth::user()->role === 'administrator')
                <a href="{{ route('pegawai.create') }}" class="btn btn-info btn-icon-text mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="plus"></i>
                    Tambah Pegawai
                </a>
            @endif
        </div>
    </div>

    @include('components.alert')

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Daftar Pegawai</h6>
                    <div class="table-responsive">
                        <table id="dataTableExample" class="table table-striped table-bordered">
                            <thead class="thead-dark">
                                <tr>
                                    <th width="80">Aksi</th>
                                    <th>nip</th>
                                    <th>Nama</th>
                                    <th>Jenis</th>
                                    <th>Jenis Mutasi</th>
                                    <th>Akses</th>
                                    <th>T T L</th>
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
                                @forelse ($pegawai as $data)
                                    <tr>
                                        <td>
                                            <div class="btn-group" role="group">
                                                @if (Auth::user()->hasAccessToMenu('data-pegawai', 'read') || Auth::user()->role === 'administrator')
                                                    <a href="{{ route('pegawai.show', $data->id) }}" class="btn btn-sm btn-success btn-icon" title="Lihat">
                                                        <i data-feather="eye"></i>
                                                    </a>
                                                @endif
                                                @if (Auth::user()->hasAccessToMenu('data-pegawai', 'update') || Auth::user()->role === 'administrator')
                                                    <a href="{{ route('pegawai.edit', $data->id) }}" class="btn btn-sm btn-primary btn-icon" title="Edit">
                                                        <i data-feather="edit"></i>
                                                    </a>
                                                @endif
                                                @if (Auth::user()->hasAccessToMenu('data-pegawai', 'delete') || Auth::user()->role === 'administrator')
                                                    <form action="{{ route('pegawai.destroy', $data->id) }}" style="display:inline;" method="POST" onsubmit="return confirm('Yakin hapus data ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger btn-icon" title="Hapus">
                                                            <i data-feather="trash"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                        <td>{{ $data->nip ?? '-' }}</td>
                                        <td><strong>{{ $data->nama }}</strong></td>
                                        <td>{{ $data->jenis ?? '-' }}</td>
                                        <td>{{ $data->jenis_mutasi ?? '-' }}</td>
                                        <td>
                                            @if($data->akses)
                                                <span class="badge badge-info">{{ $data->akses }}</span>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $data->ttl ?? '-' }}</td>
                                        <td>{{ $data->jabatan ?? '-' }}</td>
                                        <td>{{ $data->penempatan ?? '-' }}</td>
                                        <td>
                                            @if($data->grade)
                                                <span class="badge badge-warning">{{ $data->grade }}</span>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $data->pendidikan ?? '-' }}</td>
                                        <td>{{ $data->jurusan ?? '-' }}</td>
                                        <td>{{ $data->bank ?? '-' }}</td>
                                        <td>{{ $data->no_rekening ?? '-' }}</td>
                                        <td>{{ $data->atas_nama ?? '-' }}</td>
                                        <td>
                                            @if($data->tanggal_masuk)
                                                {{ $data->tanggal_masuk->format('d/m/Y') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            @if($data->tanggal_capeg)
                                                {{ $data->tanggal_capeg->format('d/m/Y') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            @if($data->tanggal_pegawai)
                                                {{ $data->tanggal_pegawai->format('d/m/Y') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $data->project ?? '-' }}</td>
                                        <td>
                                            @if($data->email_1)
                                                <a href="mailto:{{ $data->email_1 }}" class="text-primary">{{ $data->email_1 }}</a>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            @if($data->email_2)
                                                <a href="mailto:{{ $data->email_2 }}" class="text-primary">{{ $data->email_2 }}</a>
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="21" class="text-center py-4">
                                            <div class="text-muted">
                                                <i data-feather="inbox" class="mb-2" style="width: 48px; height: 48px;"></i>
                                                <p class="mb-0">Tidak ada data pegawai</p>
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
                "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
                },
                "scrollX": true,
                "scrollY": "60vh",
                "scrollCollapse": true,
                "responsive": true,
                "order": [[2, "asc"]], // Sort by nama column
                "columnDefs": [
                    { "orderable": false, "targets": 0 }, // Aksi column
                    { "width": "120px", "targets": 0 }, // Aksi column width
                    { "width": "100px", "targets": [3, 4, 5, 9, 11, 12, 13, 14, 15, 16, 17, 18] }, // Fixed width for compact columns
                    { "width": "80px", "targets": [2, 6, 7, 8, 10, 19, 20] } // Smaller width for other columns
                ]
            });
        });
    </script>
@endpush
