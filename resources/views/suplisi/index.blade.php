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
        <li class="breadcrumb-item active" aria-current="page">Suplisi</li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
    <div>
        <h4 class="mb-3 mb-md-0">Data Suplisi</h4>
    </div>
    <div class="d-flex align-items-center flex-wrap text-nowrap">
        @if (Auth::user()->role === 'operator' || Auth::user()->role === 'administrator')
            <button type="button" class="btn btn-primary btn-icon-text mb-2 mb-md-0 mr-2" id="addSuplisiBtn">
                <i class="btn-icon-prepend" data-feather="plus"></i>
                Tambah Suplisi
            </button>
            <a href="{{ route('suplisi.download-template') }}" class="btn btn-info btn-icon-text mb-2 mb-md-0 mr-2">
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
                <h6 class="card-title">Daftar Suplisi</h6>
                
                {{-- Form Pencarian & Filter --}}
                <form action="{{ route('suplisi.index') }}" method="GET" class="mb-4">
                    <div class="form-row align-items-end">
                        <div class="col-md-4 mb-2 mb-md-0">
                            <label for="search" class="sr-only">Cari</label>
                            <input type="text" name="search" id="search" class="form-control" placeholder="Cari NIP atau Nama Pegawai..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-3 mb-2 mb-md-0">
                            <label for="tahun" class="sr-only">Tahun (dari Bulan)</label>
                            <select name="tahun" id="tahun" class="form-control">
                                <option value="">Pilih Tahun</option>
                                @foreach ($years as $year)
                                    <option value="{{ $year }}" {{ request('tahun') == $year ? 'selected' : '' }}>{{ $year }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary btn-block">Filter</button>
                            @if(request('search') || request('tahun'))
                                <a href="{{ route('suplisi.index') }}" class="btn btn-secondary btn-block mt-2">Reset</a>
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
                                <th>NIP</th>
                                <th>Nama Pegawai</th>
                                <th>Bulan</th>
                                <th>Gaji</th>
                                <th>P2-1A</th>
                                <th>P2-1B</th>
                                <th>Tunjangan Lokasi</th>
                                <th>Tunjangan Perumahan</th>
                                <th>Tunjangan Transportasi</th>
                                <th>Bantuan Pulsa</th>
                                <th>Cuti</th>
                                <th>THR</th>
                                <th>IKS</th>
                                <th>IKP</th>
                                <th>Winduan</th>
                                <th>Honorarium EO</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($suplisiData as $data)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="d-flex justify-content-center">
                                            {{-- Tombol Edit mengarahkan ke halaman edit --}}
                                            <a href="{{ route('suplisi.edit', $data->id) }}" class="btn btn-sm btn-primary btn-icon mr-1">
                                                <i data-feather="edit"></i>
                                            </a>
                                            <form action="{{ route('suplisi.destroy', $data->id) }}" style="display:inline;" method="POST" onsubmit="return confirm('Yakin hapus data ini?')">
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
                                    <td>{{ $data->bulan }}</td>
                                    <td>Rp {{ number_format($data->gaji, 2, ',', '.') }}</td>
                                    <td>Rp {{ number_format($data->p2_1a, 2, ',', '.') }}</td>
                                    <td>Rp {{ number_format($data->p2_1b, 2, ',', '.') }}</td>
                                    <td>Rp {{ number_format($data->tunjangan_lokasi, 2, ',', '.') }}</td>
                                    <td>Rp {{ number_format($data->tunjangan_perumahan, 2, ',', '.') }}</td>
                                    <td>Rp {{ number_format($data->tunjangan_transportasi, 2, ',', '.') }}</td>
                                    <td>Rp {{ number_format($data->bantuan_pulsa, 2, ',', '.') }}</td>
                                    <td>Rp {{ number_format($data->cuti, 2, ',', '.') }}</td>
                                    <td>Rp {{ number_format($data->thr, 2, ',', '.') }}</td>
                                    <td>Rp {{ number_format($data->iks, 2, ',', '.') }}</td>
                                    <td>Rp {{ number_format($data->ikp, 2, ',', '.') }}</td>
                                    <td>Rp {{ number_format($data->winduan, 2, ',', '.') }}</td>
                                    <td>Rp {{ number_format($data->honorarium_eo, 2, ',', '.') }}</td>
                                    <td>Rp {{ number_format($data->total, 2, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="19" class="text-center">Tidak ada data Suplisi yang ditemukan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{-- Pagination Laravel --}}
                <div class="mt-3">
                    {{ $suplisiData->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Create Suplisi Modal (tetap ada di sini) --}}
<div class="modal fade" id="createSuplisiModal" tabindex="-1" role="dialog" aria-labelledby="createSuplisiModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createSuplisiModalLabel">Tambah Data Suplisi Baru</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="createModalContent">Loading...</div>
            </div>
        </div>
    </div>
</div>

{{-- Edit Suplisi Modal (DIHILANGKAN karena Edit sekarang di halaman terpisah) --}}
{{-- Upload Template Modal (tetap ada di sini) --}}
<div class="modal fade" id="uploadTemplateModal" tabindex="-1" role="dialog" aria-labelledby="uploadTemplateModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="uploadTemplateModalLabel">Upload Template Suplisi</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('suplisi.upload-template') }}" method="POST" enctype="multipart/form-data">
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

            // Handle add button click to load modal content dynamically
            $('#addSuplisiBtn').on('click', function() {
                const url = `{{ route('suplisi.create') }}`;
                $('#createModalContent').html('Loading...');
                $('#createSuplisiModal').modal('show');

                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(response) {
                        $('#createModalContent').html(response);
                        feather.replace();
                    },
                    error: function(xhr) {
                        $('#createModalContent').html('<div class="alert alert-danger">Gagal memuat form. Silakan coba lagi.</div>');
                        console.error("Error loading create modal:", xhr.responseText);
                    }
                });
            });

            // Handle edit button click (now a direct link, no AJAX for edit here)
            // The <a> tag around the edit button now handles the redirect directly.
            // So, remove the previous .edit-btn click handler that used AJAX.

            // Clear create modal content on close (edit modal no longer present)
            $('#createSuplisiModal').on('hidden.bs.modal', function () {
                $(this).find('#createModalContent').html('Loading...');
            });
        });
    </script>
@endpush
