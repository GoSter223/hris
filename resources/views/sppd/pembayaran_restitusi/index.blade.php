@extends('layout.master')

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/datatables-net/dataTables.bootstrap4.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/datatables-net-bs4/dataTables.bootstrap4.css') }}" rel="stylesheet" />
@endpush

@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Pembayaran Restitusi SPPD</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Pembayaran Restitusi SPPD</h4>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="row mb-3">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-2">
                            <label class="form-label">Status Pembayaran</label>
                            <select name="status_bayar" class="form-select">
                                <option value="">Semua</option>
                                <option value="belum_terbayar">Belum Terbayar</option>
                                <option value="sudah_terbayar">Sudah Terbayar</option>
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
                            <label class="form-label">Pencarian</label>
                            <input type="text" name="search" class="form-control" placeholder="Cari Nama/SPPD">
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
                    <h6 class="card-title">Daftar Pembayaran Restitusi SPPD</h6>
                    <div class="table-responsive">
                        <table id="dataTableExample" class="table table-striped table-bordered">
                            <thead class="thead-dark">
                                <tr>
                                    <th width="100">Aksi</th>
                                    <th width="150">Biaya Restitusi</th>
                                    <th width="180">Data SPPD</th>
                                    <th width="150">Nomor SPPD</th>
                                    <th width="200">Maksud Perjalanan Dinas</th>
                                    <th width="120">Kedudukan</th>
                                    <th width="120">Tujuan</th>
                                    <th width="100">Transportasi</th>
                                    <th width="80">Jarak (KM)</th>
                                    <th width="100">Tanggal Berangkat</th>
                                    <th width="100">Tanggal Kembali</th>
                                    <th width="80">Jumlah Hari</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data Dummy 1 -->
                                <tr>
                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button class="btn btn-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                <i data-feather="more-horizontal"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="#"><i data-feather="eye"></i> Lihat</a></li>
                                                <li><a class="dropdown-item text-success" href="#"><i data-feather="credit-card"></i> Bayar</a></li>
                                                <li><a class="dropdown-item" href="#"><i data-feather="download"></i> Cetak</a></li>
                                            </ul>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-center">
                                            <p class="text-muted d-block mb-1">Total Restitusi:</p>
                                            <p class="fw-bold text-success mb-1">Rp 2.500.000</p>
                                            <span class="badge badge-danger">Belum Terbayar</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <small class="text-primary fw-bold">8606048H</small><br>
                                            <strong>Shirin Al Athrus</strong><br>
                                            <small class="text-muted">Dalam Negeri</small><br>
                                            <small class="text-info">SPPD Biasa</small><br>
                                            <span class="badge badge-secondary">Fungsional VI</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong class="text-primary">2025000146</strong><br>
                                            <small class="text-muted">0146.SPPD/MUM.00.07/PLN-TRK/2025</small>
                                        </div>
                                    </td>
                                    <td>
                                        <small class="text-wrap">Pemeriksaan operasional cabang, pertemuan dengan manajemen lokal, dan penyusunan laporan evaluasi</small>
                                    </td>
                                    <td>
                                        <strong>Yogyakarta</strong>
                                    </td>
                                    <td>
                                        <strong class="text-primary">Tarakan</strong>
                                    </td>
                                    <td>Pesawat Udara</td>
                                    <td class="text-center">1.850</td>
                                    <td>20.02.2025</td>
                                    <td>05.03.2025</td>
                                    <td class="text-center">
                                        <span class="badge badge-info">14 hari</span>
                                    </td>
                                </tr>

                                <!-- Data Dummy 2 -->
                                <tr>
                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button class="btn btn-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                <i data-feather="more-horizontal"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="#"><i data-feather="eye"></i> Lihat</a></li>
                                                <li><a class="dropdown-item" href="#"><i data-feather="download"></i> Cetak</a></li>
                                                <li><a class="dropdown-item text-primary" href="#"><i data-feather="file-text"></i> Bukti Bayar</a></li>
                                            </ul>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-center">
                                            <p class="text-muted d-block mb-1">Total Restitusi:</p>
                                            <p class="fw-bold text-success mb-1">Rp 1.800.000</p>
                                            <span class="badge badge-success">Sudah Terbayar</span><br>
                                            <small class="text-muted">22.01.2025</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <small class="text-primary fw-bold">9219005ZTY</small><br>
                                            <strong>ANDITA HASUGIAN</strong><br>
                                            <small class="text-muted">Dalam Negeri</small><br>
                                            <small class="text-info">SPPD Biasa</small><br>
                                            <span class="badge badge-secondary">Supervisor Atas</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong class="text-primary">2025000145</strong><br>
                                            <small class="text-muted">0145.SPPD/MUM.00.07/PLN-TRK/2025</small>
                                        </div>
                                    </td>
                                    <td>
                                        <small class="text-wrap">Siaga Nataru dan monitoring operasional sistem kelistrikan</small>
                                    </td>
                                    <td>
                                        <strong>Jakarta</strong>
                                    </td>
                                    <td>
                                        <strong class="text-primary">Balikpapan</strong>
                                    </td>
                                    <td>Pesawat Udara</td>
                                    <td class="text-center">1.250</td>
                                    <td>22.12.2024</td>
                                    <td>28.12.2024</td>
                                    <td class="text-center">
                                        <span class="badge badge-info">7 hari</span>
                                    </td>
                                </tr>

                                <!-- Data Dummy 3 -->
                                <tr>
                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button class="btn btn-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                <i data-feather="more-horizontal"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="#"><i data-feather="eye"></i> Lihat</a></li>
                                                <li><a class="dropdown-item text-success" href="#"><i data-feather="credit-card"></i> Bayar</a></li>
                                                <li><a class="dropdown-item" href="#"><i data-feather="download"></i> Cetak</a></li>
                                            </ul>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-center">
                                            <p class="text-muted d-block mb-1">Total Restitusi:</p>
                                            <p class="fw-bold text-success mb-1">Rp 3.200.000</p>
                                            <span class="badge badge-danger">Belum Terbayar</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <small class="text-primary fw-bold">9617008IAY</small><br>
                                            <strong>RAFIAGUNG TUA SITUMORANG</strong><br>
                                            <small class="text-muted">Dalam Negeri</small><br>
                                            <small class="text-info">SPPD Biasa</small><br>
                                            <span class="badge badge-secondary">Fungsional VI</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong class="text-primary">2025000144</strong><br>
                                            <small class="text-muted">0144.SPPD/MUM.00.07/PLN-TRK/2025</small>
                                        </div>
                                    </td>
                                    <td>
                                        <small class="text-wrap">Survey lokasi dan koordinasi dengan stakeholder lokal</small>
                                    </td>
                                    <td>
                                        <strong>Jakarta</strong>
                                    </td>
                                    <td>
                                        <strong class="text-primary">Fakfak</strong>
                                    </td>
                                    <td>Pesawat Udara</td>
                                    <td class="text-center">2.100</td>
                                    <td>15.01.2025</td>
                                    <td>22.01.2025</td>
                                    <td class="text-center">
                                        <span class="badge badge-info">8 hari</span>
                                    </td>
                                </tr>

                                <!-- Data Dummy 4 -->
                                <tr>
                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button class="btn btn-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                <i data-feather="more-horizontal"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="#"><i data-feather="eye"></i> Lihat</a></li>
                                                <li><a class="dropdown-item" href="#"><i data-feather="download"></i> Cetak</a></li>
                                                <li><a class="dropdown-item text-primary" href="#"><i data-feather="file-text"></i> Bukti Bayar</a></li>
                                            </ul>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-center">
                                            <p class="text-muted d-block mb-1">Total Restitusi:</p>
                                            <p class="fw-bold text-success mb-1">Rp 1.950.000</p>
                                            <span class="badge badge-success">Sudah Terbayar</span><br>
                                            <small class="text-muted">18.02.2025</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <small class="text-primary fw-bold">9015394ZY</small><br>
                                            <strong>ROBI ISWANDI</strong><br>
                                            <small class="text-muted">Dalam Negeri</small><br>
                                            <small class="text-info">SPPD Biasa</small><br>
                                            <span class="badge badge-secondary">Supervisor Atas</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong class="text-primary">2025000143</strong><br>
                                            <small class="text-muted">0143.SPPD/MUM.00.07/PLN-TRK/2025</small>
                                        </div>
                                    </td>
                                    <td>
                                        <small class="text-wrap">Inspeksi rutin dan maintenance preventif sistem pembangkit</small>
                                    </td>
                                    <td>
                                        <strong>Jakarta</strong>
                                    </td>
                                    <td>
                                        <strong class="text-primary">Samarinda</strong>
                                    </td>
                                    <td>Pesawat Udara</td>
                                    <td class="text-center">980</td>
                                    <td>10.02.2025</td>
                                    <td>15.02.2025</td>
                                    <td class="text-center">
                                        <span class="badge badge-info">6 hari</span>
                                    </td>
                                </tr>

                                <!-- Data Dummy 5 -->
                                <tr>
                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button class="btn btn-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                <i data-feather="more-horizontal"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="#"><i data-feather="eye"></i> Lihat</a></li>
                                                <li><a class="dropdown-item text-success" href="#"><i data-feather="credit-card"></i> Bayar</a></li>
                                                <li><a class="dropdown-item" href="#"><i data-feather="download"></i> Cetak</a></li>
                                            </ul>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-center">
                                            <p class="text-muted d-block mb-1">Total Restitusi:</p>
                                            <p class="fw-bold text-success mb-1">Rp 4.100.000</p>
                                            <span class="badge badge-danger">Belum Terbayar</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <small class="text-primary fw-bold">8206390Z</small><br>
                                            <strong>PETRUS GADING AJI N.P</strong><br>
                                            <small class="text-muted">Dalam Negeri</small><br>
                                            <small class="text-info">SPPD Biasa</small><br>
                                            <span class="badge badge-secondary">Manajemen Menengah</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong class="text-primary">2025000142</strong><br>
                                            <small class="text-muted">0142.SPPD/MUM.00.07/PLN-TRK/2025</small>
                                        </div>
                                    </td>
                                    <td>
                                        <small class="text-wrap">Rapat koordinasi regional dan evaluasi kinerja operasional</small>
                                    </td>
                                    <td>
                                        <strong>Jakarta</strong>
                                    </td>
                                    <td>
                                        <strong class="text-primary">Manado</strong>
                                    </td>
                                    <td>Pesawat Udara</td>
                                    <td class="text-center">1.650</td>
                                    <td>05.03.2025</td>
                                    <td>12.03.2025</td>
                                    <td class="text-center">
                                        <span class="badge badge-info">8 hari</span>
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
                    [3, "desc"]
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
                        "width": "80px",
                        "targets": [8, 11]
                    },
                    {
                        "width": "100px",
                        "targets": [0, 7, 9, 10]
                    },
                    {
                        "width": "120px",
                        "targets": [5, 6]
                    },
                    {
                        "width": "150px",
                        "targets": [1, 3]
                    },
                    {
                        "width": "180px",
                        "targets": 2
                    },
                    {
                        "width": "200px",
                        "targets": 4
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
        /* Custom styles for pembayaran restitusi */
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

        /* Badge improvements */
        .badge {
            font-size: 0.7rem;
            font-weight: 500;
            border-radius: 0.25rem;
            display: inline-block;
            margin-bottom: 0.2rem;
        }

        /* Dropdown styling */
        .dropdown-toggle::after {
            display: none;
        }

        .dropdown-menu {
            min-width: 150px;
        }

        .dropdown-item {
            font-size: 0.875rem;
        }

        .dropdown-item i {
            width: 16px;
            height: 16px;
            margin-right: 8px;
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

        /* Payment status styling */
        .text-success {
            font-weight: 600;
        }

        /* Biaya restitusi column styling */
        .table td:nth-child(2) {
            background-color: #f8f9fa;
        }
    </style>
@endpush