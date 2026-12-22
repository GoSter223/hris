@extends('layout.master')

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/datatables-net/dataTables.bootstrap4.css') }}" rel="stylesheet" />
    <style>
        /* Custom styling for table columns to prevent wrapping if too many */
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
            <li class="breadcrumb-item"><a href="{{ url('#') }}">Payroll</a></li>
            <li class="breadcrumb-item active" aria-current="page">Natura</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Data Natura</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @if (Auth::user()->role === 'operator' || Auth::user()->role === 'admin')
                <a href="{{ route('natura.create') }}" class="btn btn-primary btn-icon-text mb-2 mb-md-0 mr-2">
                    <i class="btn-icon-prepend" data-feather="plus"></i>
                    Tambah Natura
                </a>
                <a href="{{ route('natura.download-template') }}" class="btn btn-info btn-icon-text mb-2 mb-md-0 mr-2">
                    <i class="btn-icon-prepend" data-feather="download-cloud"></i>
                    Download Template
                </a>
                <button type="button" class="btn btn-warning btn-icon-text mb-2 mb-md-0" data-toggle="modal"
                    data-target="#uploadTemplateModal">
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
                    <h6 class="card-title">Daftar Natura</h6>

                    <form action="{{ route('natura.index') }}" method="GET" class="mb-4">
                        <div class="form-row align-items-end">
                            <div class="col-md-3 mb-2 mb-md-0">
                                <label for="search" class="sr-only">Cari</label>
                                <input type="text" name="search" id="search" class="form-control"
                                    placeholder="Cari NIP atau Nama Pegawai..." value="{{ request('search') }}">
                            </div>
                            <div class="col-md-2 mb-2 mb-md-0">
                                <label for="tahun" class="sr-only">Tahun</label>
                                <select name="tahun" id="tahun" class="form-control">
                                    <option value="">Pilih Tahun</option>
                                    @foreach ($years as $year)
                                        <option value="{{ $year }}"
                                            {{ request('tahun') == $year ? 'selected' : '' }}>{{ $year }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 mb-2 mb-md-0">
                                <label for="bulan" class="sr-only">Bulan</label>
                                <select name="bulan" id="bulan" class="form-control">
                                    <option value="">Pilih Bulan</option>
                                    @foreach ($months as $key => $value)
                                        <option value="{{ $key }}"
                                            {{ request('bulan') == $key ? 'selected' : '' }}>{{ $value }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary btn-block">Filter</button>
                                @if (request('search') || request('tahun') || request('bulan'))
                                    <a href="{{ route('natura.index') }}"
                                        class="btn btn-secondary btn-block mt-2">Reset</a>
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
                                    <th>Tahun</th>
                                    <th>Bulan</th>
                                    <th>NIP</th>
                                    <th>Nama Pegawai</th>
                                    <th>Jabatan</th>
                                    <th>COP Kendaraan</th>
                                    <th>Fasilitas HP</th>
                                    <th>Reimburse Kesehatan</th>
                                    <th>Asuransi Kesehatan</th>
                                    <th>Sarana Kerja</th>
                                    <th>SPPD Manual</th>
                                    <th>Asuransi Purna Jabatan</th>
                                    <th>Medical Check Up</th>
                                    <th>Non Rutin Penyesuaian</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($naturaData as $data)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="d-flex justify-content-center">
                                                <a href="{{ route('natura.show', $data->id) }}"
                                                    class="btn btn-sm btn-info btn-icon mr-1">
                                                    <i data-feather="eye"></i>
                                                </a>
                                                <a href="{{ route('natura.edit', $data->id) }}"
                                                    class="btn btn-sm btn-primary btn-icon mr-1">
                                                    <i data-feather="edit"></i>
                                                </a>
                                                <form action="{{ route('natura.destroy', $data->id) }}"
                                                    style="display:inline;" method="POST"
                                                    onsubmit="return confirm('Yakin hapus data ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger btn-icon">
                                                        <i data-feather="trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                        <td>{{ $data->tahun_realisasi }}</td>
                                        <td>{{ $months[$data->bulan_realisasi] ?? $data->bulan_realisasi }}</td>
                                        <td>{{ $data->nip }}</td>
                                        <td>{{ $data->nama_pegawai }}</td>
                                        <td>{{ $data->jabatan }}</td>
                                        <td>Rp {{ number_format($data->cop_kendaraan, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->fasilitas_hp, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->reimburse_kesehatan, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->asuransi_kesehatan, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->sarana_kerja, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->sppd_manual, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->asuransi_purna_jabatan, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->medical_check_up, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->non_rutin_penyesuaian, 2, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="16" class="text-center">Tidak ada data Natura yang ditemukan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $naturaData->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="uploadTemplateModal" tabindex="-1" role="dialog"
        aria-labelledby="uploadTemplateModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="uploadTemplateModalLabel">Upload Template Natura</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('natura.upload-template') }}" method="POST" enctype="multipart/form-data">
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
