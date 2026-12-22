@extends('layout.master')

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/datatables-net/dataTables.bootstrap4.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/datatables-net-bs4/dataTables.bootstrap4.css') }}" rel="stylesheet" />
@endpush

@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Monitoring Approval SPPD</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Monitoring Approval SPPD</h4>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="row mb-3">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-2">
                            <label class="form-label">Status Approval</label>
                            <select name="status" class="form-select">
                                <option value="">Semua Status</option>
                                <option value="menunggu_approval">Menunggu Approval</option>
                                <option value="disetujui">Disetujui</option>
                                <option value="ditolak">Ditolak</option>
                                <option value="selesai">Selesai</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Tanggal Akhir</label>
                            <input type="date" name="tanggal_akhir" class="form-control">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">NIP/Nama</label>
                            <input type="text" name="pencarian" class="form-control" placeholder="Cari NIP/Nama">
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
                    <h6 class="card-title">Daftar SPPD Monitoring Approval</h6>
                    <div class="table-responsive">
                        <table id="dataTableExample" class="table table-striped table-bordered">
                            <thead class="thead-dark">
                                <tr>
                                    <th width="200">Data SPPD</th>
                                    <th width="200">No. SPPD & Maksud</th>
                                    <th width="150">Kedudukan/Tujuan</th>
                                    <th width="120">Periode SPPD</th>
                                    <th width="150">Approval Atasan (1)</th>
                                    <th width="150">Approval Atasan (2)</th>
                                    <th width="150">Approval SDM</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data Dummy berdasarkan contoh yang diberikan -->
                                <tr>
                                    <td>
                                        <div>
                                            <small class="text-primary fw-bold">8206390Z</small><br>
                                            <strong>PETRUS GADING AJI N.P</strong><br>
                                            <small class="text-info">SPPD Biasa</small><br>
                                            <span class="badge badge-secondary">Manajemen Menengah / Fungsional II</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong class="text-primary">2025000054</strong><br>
                                            <small class="text-muted">0054.SPPD/MUM.00.07/PLN-TRK/2025</small><br>
                                            <small class="text-wrap">Courtesy Visit</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>Jakarta</strong><br>
                                            <i data-feather="arrow-down" class="text-muted" style="width: 12px;"></i><br>
                                            <strong class="text-primary">NTT</strong>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <small class="text-muted">05.11.2024</small><br>
                                            <small class="text-muted">s.d</small><br>
                                            <small class="text-muted">06.11.2024</small><br>
                                            <span class="badge badge-info">2 hari</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong class="text-success">FEBY JOKO PRIHARTO</strong><br>
                                            <small class="text-muted">DIREKTUR UTAMA</small><br>
                                            <span class="badge badge-warning">Menunggu Approval</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-center">
                                            <span class="text-muted">-</span><br>
                                            <span class="badge badge-secondary">Belum Diperlukan</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong class="text-success">MUHAMMAD TAUFIQ</strong><br>
                                            <small class="text-muted">MANAGER PELAYANAN HUMAN CAPITAL DAN UMUM</small><br>
                                            <span class="badge badge-warning">Menunggu Approval</span><br>
                                            <hr class="my-1">
                                            <strong class="text-success">FAJRI SE</strong><br>
                                            <small class="text-muted">VICE PRESIDENT KEUANGAN</small><br>
                                            <span class="badge badge-warning">Menunggu Approval</span>
                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <div>
                                            <small class="text-primary fw-bold">8206390Z</small><br>
                                            <strong>PETRUS GADING AJI N.P</strong><br>
                                            <small class="text-info">SPPD Biasa</small><br>
                                            <span class="badge badge-secondary">Manajemen Menengah / Fungsional II</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong class="text-primary">2025000053</strong><br>
                                            <small class="text-muted">0053.SPPD/MUM.00.07/PLN-TRK/2025</small><br>
                                            <small class="text-wrap">Stakeholder Management Visit</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>Jakarta</strong><br>
                                            <i data-feather="arrow-down" class="text-muted" style="width: 12px;"></i><br>
                                            <strong class="text-primary">Yogyakarta, Semarang</strong>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <small class="text-muted">24.10.2024</small><br>
                                            <small class="text-muted">s.d</small><br>
                                            <small class="text-muted">25.10.2024</small><br>
                                            <span class="badge badge-info">2 hari</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong class="text-success">FEBY JOKO PRIHARTO</strong><br>
                                            <small class="text-muted">DIREKTUR UTAMA</small><br>
                                            <span class="badge badge-warning">Menunggu Approval</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-center">
                                            <span class="text-muted">-</span><br>
                                            <span class="badge badge-secondary">Belum Diperlukan</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong class="text-success">MUHAMMAD TAUFIQ</strong><br>
                                            <small class="text-muted">MANAGER PELAYANAN HUMAN CAPITAL DAN UMUM</small><br>
                                            <span class="badge badge-warning">Menunggu Approval</span><br>
                                            <hr class="my-1">
                                            <strong class="text-success">FAJRI SE</strong><br>
                                            <small class="text-muted">VICE PRESIDENT KEUANGAN</small><br>
                                            <span class="badge badge-warning">Menunggu Approval</span>
                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <div>
                                            <small class="text-primary fw-bold">9219005ZTY</small><br>
                                            <strong>ANDITA HASUGIAN</strong><br>
                                            <small class="text-info">SPPD Biasa</small><br>
                                            <span class="badge badge-secondary">Supervisor Atas / Fungional IV</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong class="text-primary">2025000037</strong><br>
                                            <small class="text-muted">0037.SPPD/MUM.00.07/PLN-TRK/2025</small><br>
                                            <small class="text-wrap">Siaga Nataru</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>Jakarta</strong><br>
                                            <i data-feather="arrow-down" class="text-muted" style="width: 12px;"></i><br>
                                            <strong class="text-primary">Tarakan</strong>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <small class="text-muted">20.12.2024</small><br>
                                            <small class="text-muted">s.d</small><br>
                                            <small class="text-muted">25.12.2024</small><br>
                                            <span class="badge badge-info">6 hari</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong class="text-success">FEBY JOKO PRIHARTO</strong><br>
                                            <small class="text-muted">DIREKTUR UTAMA</small><br>
                                            <span class="badge badge-success">Disetujui</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-center">
                                            <span class="text-muted">-</span><br>
                                            <span class="badge badge-secondary">Belum Diperlukan</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong class="text-success">MUHAMMAD TAUFIQ</strong><br>
                                            <small class="text-muted">MANAGER PELAYANAN HUMAN CAPITAL DAN UMUM</small><br>
                                            <span class="badge badge-success">Disetujui</span><br>
                                            <hr class="my-1">
                                            <strong class="text-success">FAJRI SE</strong><br>
                                            <small class="text-muted">VICE PRESIDENT KEUANGAN</small><br>
                                            <span class="badge badge-warning">Menunggu Approval</span>
                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <div>
                                            <small class="text-primary fw-bold">9617008IAY</small><br>
                                            <strong>RAFIAGUNG TUA SITUMORANG</strong><br>
                                            <small class="text-info">SPPD Biasa</small><br>
                                            <span class="badge badge-secondary">Fungsional VI</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong class="text-primary">2025000035</strong><br>
                                            <small class="text-muted">0035.SPPD/MUM.00.07/PLN-TRK/2025</small><br>
                                            <small class="text-wrap">Siaga Nataru Khusus Fakfak (Penugasan UIW PPB)</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>Jakarta</strong><br>
                                            <i data-feather="arrow-down" class="text-muted" style="width: 12px;"></i><br>
                                            <strong class="text-primary">Fakfak</strong>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <small class="text-muted">22.12.2024</small><br>
                                            <small class="text-muted">s.d</small><br>
                                            <small class="text-muted">28.12.2024</small><br>
                                            <span class="badge badge-info">7 hari</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong class="text-success">FEBY JOKO PRIHARTO</strong><br>
                                            <small class="text-muted">DIREKTUR UTAMA</small><br>
                                            <span class="badge badge-success">Disetujui</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-center">
                                            <span class="text-muted">-</span><br>
                                            <span class="badge badge-secondary">Belum Diperlukan</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong class="text-success">MUHAMMAD TAUFIQ</strong><br>
                                            <small class="text-muted">MANAGER PELAYANAN HUMAN CAPITAL DAN UMUM</small><br>
                                            <span class="badge badge-success">Disetujui</span><br>
                                            <hr class="my-1">
                                            <strong class="text-success">FAJRI SE</strong><br>
                                            <small class="text-muted">VICE PRESIDENT KEUANGAN</small><br>
                                            <span class="badge badge-success">Disetujui</span>
                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <div>
                                            <small class="text-primary fw-bold">9015394ZY</small><br>
                                            <strong>ROBI ISWANDI</strong><br>
                                            <small class="text-info">SPPD Biasa</small><br>
                                            <span class="badge badge-secondary">Supervisor Atas / Fungional IV</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong class="text-primary">2025000034</strong><br>
                                            <small class="text-muted">0034.SPPD/MUM.00.07/PLN-TRK/2025</small><br>
                                            <small class="text-wrap">Melakukan survey mesin</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>Jakarta</strong><br>
                                            <i data-feather="arrow-down" class="text-muted" style="width: 12px;"></i><br>
                                            <strong class="text-primary">Balikpapan</strong>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <small class="text-muted">15.01.2025</small><br>
                                            <small class="text-muted">s.d</small><br>
                                            <small class="text-muted">18.01.2025</small><br>
                                            <span class="badge badge-info">4 hari</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong class="text-success">FEBY JOKO PRIHARTO</strong><br>
                                            <small class="text-muted">DIREKTUR UTAMA</small><br>
                                            <span class="badge badge-danger">Ditolak</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-center">
                                            <span class="text-muted">-</span><br>
                                            <span class="badge badge-secondary">Belum Diperlukan</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong class="text-success">MUHAMMAD TAUFIQ</strong><br>
                                            <small class="text-muted">MANAGER PELAYANAN HUMAN CAPITAL DAN UMUM</small><br>
                                            <span class="badge badge-secondary">Belum Diproses</span><br>
                                            <hr class="my-1">
                                            <strong class="text-success">FAJRI SE</strong><br>
                                            <small class="text-muted">VICE PRESIDENT KEUANGAN</small><br>
                                            <span class="badge badge-secondary">Belum Diproses</span>
                                        </div>
                                    </td>
                                </tr>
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
                    [1, "desc"]
                ], // Sort by nomor SPPD descending
                "columnDefs": [{
                        "orderable": true,
                        "targets": "_all"
                    },
                    {
                        "className": "text-left",
                        "targets": "_all"
                    },
                    {
                        "width": "200px",
                        "targets": [0, 1]
                    },
                    {
                        "width": "150px",
                        "targets": [2, 4, 5, 6]
                    },
                    {
                        "width": "120px",
                        "targets": 3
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
        /* Custom styles for approval monitoring */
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
            display: inline-block;
            margin-bottom: 0.2rem;
        }

        /* Approval section styling */
        .approval-section {
            border-left: 3px solid #dee2e6;
            padding-left: 0.5rem;
            margin-bottom: 0.5rem;
        }

        .approval-section.approved {
            border-left-color: #28a745;
        }

        .approval-section.pending {
            border-left-color: #ffc107;
        }

        .approval-section.rejected {
            border-left-color: #dc3545;
        }

        /* Separator line */
        hr.my-1 {
            margin: 0.5rem 0;
            border-top: 1px solid #dee2e6;
        }

        /* Enhanced readability */
        .table-responsive {
            border-radius: 0.375rem;
        }

        /* Custom header styling */
        .thead-dark th {
            background-color: #343a40;
            border-color: #454d55;
            color: #fff;
            font-weight: 600;
            font-size: 0.875rem;
        }
    </style>
@endpush