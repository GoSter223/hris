@extends('layout.master')

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/datatables-net/dataTables.bootstrap4.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/datatables-net-bs4/dataTables.bootstrap4.css') }}" rel="stylesheet" />
@endpush

@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Validasi SPPD</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Validasi SPPD</h4>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="row mb-3">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="">Belum Terbayar</option>
                                <option value="menunggu_approval">Menunggu Approval</option>
                                <option value="disetujui">Disetujui</option>
                                <option value="ditolak">Ditolak</option>
                                <option value="selesai">Selesai</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Pencarian NIP/Nama</label>
                            <input type="text" name="search" class="form-control"
                                placeholder="Masukkan NIP atau Nama..." value="">
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2">
                                <i data-feather="search"></i> Cari
                            </button>
                            <a href="#" class="btn btn-secondary">
                                <i data-feather="refresh-cw"></i>
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Daftar SPPD</h6>
                    <div class="table-responsive">
                        <table id="dataTableExample" class="table table-striped table-bordered">
                            <thead class="thead-dark">
                                <tr>
                                    <th width="100">Aksi</th>
                                    <th width="120">Perhitungan Biaya</th>
                                    <th width="200">Biaya SPPD</th>
                                    <th width="180">Nama Pegawai</th>
                                    <th width="200">No. SPPD & Maksud</th>
                                    <th width="120">Biaya SPPD</th>
                                    <th width="100">Kedudukan</th>
                                    <th width="100">Tujuan</th>
                                    <th width="100">Transportasi</th>
                                    <th width="80">Jarak (KM)</th>
                                    <th width="100">Tgl. Berangkat</th>
                                    <th width="100">Tgl. Kembali</th>
                                    <th width="80">Jumlah Hari</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($sppdList as $sppd)
                                    <!-- Data Dummy 1 -->
                                    <tr>
                                        <td>
                                            <div class="btn-group-horizontal btn-group-sm" role="group">
                                                <a href="#" class="btn btn-primary btn-icon btn-xs mb-1"
                                                    title="Edit">
                                                    <i data-feather="check"></i>
                                                </a>
                                                <button type="button" class="btn btn-danger btn-icon btn-xs mb-1"
                                                    title="Hapus" onclick="return confirm('Yakin hapus data SPPD ini?')">
                                                    <i data-feather="x"></i>
                                                </button>
                                            </div>
                                            <div class="btn-group-vertical btn-group-sm gap-1" role="group">
                                                <a href="#" class="btn btn-info btn-sm">
                                                    <i data-feather="calculator"></i> APPROVAL
                                                </a>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="btn-group-vertical btn-group-sm gap-1" role="group">
                                                <div>
                                                    <div class="btn-group-horizontal btn-group-sm" role="group">
                                                        <a href="#" class="btn btn-primary btn-icon btn-xs mb-1"
                                                            title="pengaturan">
                                                            <i data-feather="settings"></i>
                                                        </a>
                                                        <button type="button" class="btn btn-danger btn-icon btn-xs mb-1"
                                                            title="Hapus"
                                                            onclick="return confirm('Yakin hapus data SPPD ini?')">
                                                            <i data-feather="refresh-ccw"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="btn-group-horizontal btn-group-sm" role="group">
                                                        <a href="#" class="btn btn-primary btn-icon btn-xs mb-1"
                                                            title="Edit">
                                                            <i data-feather="credit-card"></i>
                                                        </a>
                                                        <button type="button" class="btn btn-danger btn-icon btn-xs mb-1"
                                                            title="Hapus"
                                                            onclick="return confirm('Yakin hapus data SPPD ini?')">
                                                            <i data-feather="file"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="">
                                                <p class="text-muted d-block">Total Biaya SPPD:</p>
                                                <p class="fw-bold">Rp {{ number_format($sppd->total_biaya, 0, ',', '.') }}
                                                </p>

                                                <p class="text-muted d-block mt-2">Validasi Biaya:</p>
                                                <div class="btn-group-horizontal btn-group-sm" role="group">
                                                    <button type="button" class="btn btn-danger btn-icon btn-xs mb-1"
                                                        title="Hapus"
                                                        onclick="return confirm('Yakin hapus data SPPD ini?')">
                                                        <i data-feather="x"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <small
                                                    class="text-primary fw-bold">{{ optional($sppd->pegawai)->nip }}</small><br>
                                                <strong>{{ optional($sppd->pegawai)->nama_pegawai }}</strong><br>
                                                <small class="text-muted">{{ $sppd->jenis_perjalanan }}</small><br>
                                                <small class="text-info">{{ $sppd->tipe_sppd }}</small><br>
                                                <span
                                                    class="badge bg-secondary">{{ optional($sppd->pegawai)->jabatan }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <strong class="text-primary">{{ $sppd->nomor_sppd_unik }}</strong><br>
                                                <small class="text-muted">{{ $sppd->nomor_surat }}</small><br>
                                                <small class="text-wrap">{{ $sppd->maksud_perjalanan }}</small><br>
                                                <small class="text-info">Cost Center:</small><br>
                                                <small
                                                    class="text-success">{{ $sppd->cost_center_code }}<br>{{ $sppd->cost_center_description }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <small class="text-muted">Total Biaya SPPD:</small><br>
                                                <strong class="text-success">Rp
                                                    {{ number_format($sppd->total_biaya, 0, ',', '.') }}</strong><br>
                                                <small class="text-muted">Total Restitusi:</small><br>
                                                <strong class="text-primary">Rp
                                                    {{ number_format($sppd->total_restitusi, 0, ',', '.') }}</strong>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ optional($sppd->kotaAsal)->nama_kota }}</strong><br>
                                                <i data-feather="arrow-down" class="text-muted"
                                                    style="width: 12px;"></i><br>
                                                <strong
                                                    class="text-primary">{{ optional($sppd->kotaTujuan)->nama_kota }}</strong>
                                            </div>
                                        </td>
                                        <td><strong>{{ optional($sppd->kotaTujuan)->nama_kota }}</strong></td>
                                        <td>{{ $sppd->transportasi }}</td>
                                        <td class="text-center">{{ number_format($sppd->jarak_km, 0, ',', '.') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($sppd->tanggal_berangkat)->format('d.m.Y') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($sppd->tanggal_kembali)->format('d.m.Y') }}</td>
                                        <td class="text-center">
                                            @php
                                                $hari =
                                                    \Carbon\Carbon::parse($sppd->tanggal_kembali)->diffInDays(
                                                        \Carbon\Carbon::parse($sppd->tanggal_berangkat),
                                                    ) + 1;
                                            @endphp
                                            <span class="badge bg-info">{{ $hari }} hari</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="13" class="text-center">Tidak ada data untuk ditampilkan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        feather.replace();
    </script>
@endsection

@push('plugin-scripts')
    <script src="{{ asset('assets/plugins/datatables-net/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('assets/plugins/datatables-net-bs4/dataTables.bootstrap4.js') }}"></script>
    <script src="https://unpkg.com/feather-icons"></script>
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
                "scrollY": "65vh",
                "scrollCollapse": true,
                "responsive": false,
                "order": [
                    [10, "desc"]
                ], // Sort by tanggal berangkat descending
                "columnDefs": [{
                        "orderable": false,
                        "targets": [0, 1]
                    }, // Aksi dan perhitungan biaya column
                    {
                        "className": "text-center",
                        "targets": [0, 9, 12]
                    }, // Center alignment
                    {
                        "width": "100px",
                        "targets": 0
                    },
                    {
                        "width": "120px",
                        "targets": 1
                    },
                    {
                        "width": "200px",
                        "targets": 2
                    },
                    {
                        "width": "180px",
                        "targets": 3
                    },
                    {
                        "width": "200px",
                        "targets": 4
                    },
                    {
                        "width": "120px",
                        "targets": 5
                    },
                    {
                        "width": "100px",
                        "targets": [6, 7, 8, 10, 11]
                    },
                    {
                        "width": "80px",
                        "targets": [9, 12]
                    }
                ]
            });
            // Feather icons refresh after DataTable initialization
            setTimeout(function() {
                feather.replace();
            }, 100);
        });
    </script>

    <style>
        /* Custom styles for timeline compact */
        .timeline-compact {
            font-size: 0.75rem;
            line-height: 1.2;
        }

        .timeline-compact .badge {
            font-size: 0.65rem;
            padding: 0.25rem 0.5rem;
            margin-bottom: 0.1rem;
        }

        /* Button sizing */
        .btn-xs {
            padding: 0.125rem 0.25rem;
            font-size: 0.75rem;
            line-height: 1.2;
        }

        .btn-xs i {
            width: 12px;
            height: 12px;
        }

        /* Table cell styling */
        .table td {
            vertical-align: top;
            padding: 0.5rem;
        }

        .table th {
            vertical-align: middle;
            padding: 0.75rem 0.5rem;
        }

        /* Text wrapping */
        .text-wrap {
            word-break: break-word;
            white-space: normal;
        }

        /* Status badges color variations */
        .badge-warning {
            background-color: #ffc107;
            color: #000;
        }

        .badge-success {
            background-color: #28a745;
            color: #fff;
        }

        .badge-danger {
            background-color: #dc3545;
            color: #fff;
        }

        .badge-info {
            background-color: #17a2b8;
            color: #fff;
        }

        .badge-secondary {
            background-color: #6c757d;
            color: #fff;
        }

        /* Custom spacing */
        .fw-bold {
            font-weight: 600;
        }

        /* Arrow styling */
        .text-muted i {
            opacity: 0.7;
        }

        /* Badge improvements */
        .badge {
            font-size: 0.7rem;
            font-weight: 500;
            border-radius: 0.25rem;
        }
    </style>
@endpush
