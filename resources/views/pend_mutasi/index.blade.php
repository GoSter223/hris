@extends('layout.master')

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/datatables-net/dataTables.bootstrap4.css') }}" rel="stylesheet" />
@endpush

@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ url('#') }}">Payroll</a></li>
            <li class="breadcrumb-item active" aria-current="page">Pendapatan Mutasi</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Data Pendapatan Mutasi</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @if (Auth::user()->role === 'operator' || Auth::user()->role === 'administrator')
                <button type="button" class="btn btn-primary btn-icon-text mb-2 mb-md-0 mr-2" id="addPendMutasiBtn">
                    <i class="btn-icon-prepend" data-feather="plus"></i>
                    Tambah Pend. Mutasi
                </button>
                <a href="{{ route('pend-mutasi.download-template') }}" class="btn btn-info btn-icon-text mb-2 mb-md-0 mr-2">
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
                    <h6 class="card-title">Daftar Pendapatan Mutasi</h6>

                    <form action="{{ route('pend-mutasi.index') }}" method="GET" class="mb-4">
                        <div class="form-row align-items-end">
                            <div class="col-md-4 mb-2 mb-md-0">
                                <label for="search" class="sr-only">Cari</label>
                                <input type="text" name="search" id="search" class="form-control"
                                    placeholder="Cari NIP atau Nama Pegawai..." value="{{ request('search') }}">
                            </div>
                            <div class="col-md-3 mb-2 mb-md-0">
                                <label for="tahun" class="sr-only">Tahun</label>
                                <select name="tahun" id="tahun" class="form-control">
                                    <option value="">Pilih Tahun</option>
                                    @foreach ($years as $year)
                                        <option value="{{ $year }}"
                                            {{ request('tahun') == $year ? 'selected' : '' }}>{{ $year }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary btn-block">Filter</button>
                                @if (request('search') || request('tahun'))
                                    <a href="{{ route('pend-mutasi.index') }}"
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
                                    <th>NIP</th>
                                    <th>Nama Pegawai</th>
                                    <th>Tahun</th>
                                    <th>Bulan Awal</th>
                                    <th>Bulan Akhir</th>
                                    <th>Pendapatan Netto</th>
                                    <th>PPh Terpotong</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pendMutasi as $data)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="d-flex justify-content-center">
                                                <a href="{{ route('pend-mutasi.edit', $data->id) }}"
                                                    class="btn btn-sm btn-primary btn-icon mr-1">
                                                    <i data-feather="edit"></i>
                                                </a>
                                                <form action="{{ route('pend-mutasi.destroy', $data->id) }}"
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
                                        <td>{{ $data->nip }}</td>
                                        <td>{{ $data->nama_pegawai }}</td>
                                        <td>{{ $data->tahun }}</td>
                                        <td>{{ $data->bulan_awal }}</td>
                                        <td>{{ $data->bulan_akhir }}</td>
                                        <td>Rp {{ number_format($data->pendapatan_netto, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->pph_terpotong, 2, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">Tidak ada data pendapatan mutasi yang
                                            ditemukan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $pendMutasi->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="createPendMutasiModal" tabindex="-1" role="dialog"
        aria-labelledby="createPendMutasiModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createPendMutasiModalLabel">Tambah Data Pendapatan Mutasi Baru</h5>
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

    <div class="modal fade" id="uploadTemplateModal" tabindex="-1" role="dialog"
        aria-labelledby="uploadTemplateModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="uploadTemplateModalLabel">Upload Template Pendapatan Mutasi</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('pend-mutasi.upload-template') }}" method="POST" enctype="multipart/form-data">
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
            $('#addPendMutasiBtn').on('click', function() {
                const url = `{{ route('pend-mutasi.create') }}`;
                $('#createModalContent').html('Loading...');
                $('#createPendMutasiModal').modal('show'); // Tampilkan modal dulu

                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(response) {
                        $('#createModalContent').html(response);
                        feather.replace(); // Re-initialize feather icons for new content
                    },
                    error: function(xhr) {
                        $('#createModalContent').html(
                            '<div class="alert alert-danger">Gagal memuat form. Silakan coba lagi.</div>'
                            );
                        console.error("Error loading create modal:", xhr.responseText);
                    }
                });
            });

            // Handle edit button click (now a direct link, no AJAX for edit here)
            // The <a> tag around the edit button now handles the redirect directly.
            // So, remove the previous .edit-btn click handler that used AJAX.

            // Clear create modal content on close (edit modal no longer present)
            $('#createPendMutasiModal').on('hidden.bs.modal', function() {
                $(this).find('#createModalContent').html('Loading...');
            });
        });
    </script>
@endpush
