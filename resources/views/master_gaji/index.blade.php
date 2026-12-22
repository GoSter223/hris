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
            <li class="breadcrumb-item"><a href="{{ url('#') }}">Payroll</a></li>
            <li class="breadcrumb-item active" aria-current="page">Master Gaji</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Data Master Gaji</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @if (Auth::user()->role === 'administrator' ||
                    Auth::user()->hasAccessToMenu('master-gaji', 'create') ||
                    Auth::user()->hasAccessToMenu('master-gaji', 'update'))
                {{-- Tombol Export, bisa disesuaikan jika ingin mengunduh data Master Gaji --}}
                <a href="{{ route('master-gaji.export') }}" class="btn btn-success btn-icon-text mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="download"></i>
                    Export Excel
                </a>
            @endif
        </div>
    </div>

    @include('components.alert')

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Daftar Master Gaji</h6>

                    {{-- Form Pencarian --}}
                    <form action="{{ route('master-gaji.index') }}" method="GET" class="mb-4">
                        <div class="form-row align-items-end">
                            <div class="col-md-4 mb-2 mb-md-0">
                                <label for="search" class="sr-only">Cari</label>
                                <input type="text" name="search" id="search" class="form-control"
                                    placeholder="Cari nip atau Nama Pegawai..." value="{{ request('search') }}">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary btn-block">Cari</button>
                                @if (request('search'))
                                    <a href="{{ route('master-gaji.index') }}"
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
                                    <th>nip</th>
                                    <th>Nama Pegawai</th>
                                    <th>Gaji Dasar</th>
                                    <th>Honorium</th>
                                    <th>Honorer</th>
                                    <th>Tarif Grade (P1)</th>
                                    <th>T. Posisi (P2-1A)</th>
                                    <th>T. Posisi (P2-1B)</th>
                                    <th>T. Lokasi</th>
                                    <th>T. Perumahan</th>
                                    <th>T. Transportasi</th>
                                    <th>T. Komunikasi</th>
                                    <th>DPLK Dibayar (Perusahaan)</th>
                                    {{-- Tunjangan Lainnya --}}
                                    <th colspan="2">Tunjangan Lainnya (1)</th>
                                    <th colspan="2">Tunjangan Lainnya (2)</th>
                                    <th colspan="2">Tunjangan Lainnya (3)</th>
                                    <th colspan="2">Tunjangan Lainnya (4)</th>
                                    {{-- Potongan Perusahaan --}}
                                    <th colspan="2">JP (Perusahaan)</th>
                                    <th colspan="2">JKM (Perusahaan)</th>
                                    <th colspan="2">JKK (Perusahaan)</th>
                                    <th colspan="2">JHT (Perusahaan)</th>
                                    <th>BPJS Kes (%) (Perusahaan)</th>
                                    {{-- Potongan Pegawai --}}
                                    <th colspan="2">JP (Pegawai)</th>
                                    <th colspan="2">JHT (Pegawai)</th>
                                    <th>BPJS Kes (%) (Pegawai)</th>
                                    {{-- Potongan Lainnya --}}
                                    <th>Potongan Koperasi</th>
                                    <th>Potongan Bazis</th>
                                    <th>DPLK Persero</th>
                                    <th>DPLK Dibayar Pegawai (%)</th>
                                    <th>Pot DPLK Pribadi</th>
                                    <th>COP Kendaraan</th>
                                    <th>Iuran Peserta</th>
                                    <th>Potongan BRPR</th>
                                    <th>Sewa Mess</th>
                                    <th>Potongan Qurban</th>
                                    <th>Potongan Arisan</th>
                                    <th colspan="2">Pot. Lainnya (1)</th>
                                    <th colspan="2">Pot. Lainnya (2)</th>
                                    <th colspan="2">Pot. Lainnya (3)</th>
                                    <th colspan="2">Pot. Lainnya (4)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($masterGaji as $data)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="d-flex justify-content-center">
                                                @if (Auth::user()->role === 'administrator' || Auth::user()->hasAccessToMenu('master-gaji', 'update'))
                                                    <a href="{{ route('master-gaji.edit', $data->id) }}"
                                                        class="btn btn-sm btn-primary btn-icon mr-1">
                                                        <i data-feather="edit"></i>
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                        <td>{{ $data->dataPegawai->nip ?? 'N/A' }}</td>
                                        <td>{{ $data->dataPegawai->nama_pegawai ?? 'N/A' }}</td>
                                        <td>Rp {{ number_format($data->gaji_dasar, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->honorium, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->honorer, 2, ',', '.') }}</td>
                                        <td>{{ number_format($data->tarif_grade_p1, 2, ',', '.') ?? '-' }}</td>
                                        <td>Rp {{ number_format($data->t_posisi_p2_1a, 2, ',', '.') ?? '-' }}</td>
                                        <td>Rp {{ number_format($data->t_posisi_p2_1b, 2, ',', '.') ?? '-' }}</td>
                                        <td>Rp {{ number_format($data->t_lokasi, 2, ',', '.') ?? '-' }}</td>
                                        <td>Rp {{ number_format($data->t_perumahan, 2, ',', '.') ?? '-' }}</td>
                                        <td>Rp {{ number_format($data->t_transportasi, 2, ',', '.') ?? '-' }}</td>
                                        <td>Rp {{ number_format($data->t_komunikasi, 2, ',', '.') ?? '-' }}</td>
                                        <td>Rp {{ number_format($data->dplk_dibayar_perusahaan, 2, ',', '.') ?? '-' }}</td>

                                        <td>{{ $data->tunjangan_lainnya1_uraian ?? '-' }}</td>
                                        <td>Rp {{ number_format($data->tunjangan_lainnya1_rupiah, 2, ',', '.') ?? '-' }}
                                        </td>
                                        <td>{{ $data->tunjangan_lainnya2_uraian ?? '-' }}</td>
                                        <td>Rp {{ number_format($data->tunjangan_lainnya2_rupiah, 2, ',', '.') ?? '-' }}
                                        </td>
                                        <td>{{ $data->tunjangan_lainnya3_uraian ?? '-' }}</td>
                                        <td>Rp {{ number_format($data->tunjangan_lainnya3_rupiah, 2, ',', '.') ?? '-' }}
                                        </td>
                                        <td>{{ $data->tunjangan_lainnya4_uraian ?? '-' }}</td>
                                        <td>Rp {{ number_format($data->tunjangan_lainnya4_rupiah, 2, ',', '.') ?? '-' }}
                                        </td>

                                        <td>{{ number_format($data->jp_perusahaan_persen, 2, ',', '.') ?? '-' }}%</td>
                                        <td>Rp {{ number_format($data->jp_perusahaan_rupiah, 2, ',', '.') ?? '-' }}</td>
                                        <td>{{ number_format($data->jkm_perusahaan_persen, 2, ',', '.') ?? '-' }}%</td>
                                        <td>Rp {{ number_format($data->jkm_perusahaan_rupiah, 2, ',', '.') ?? '-' }}</td>
                                        <td>{{ number_format($data->jkk_perusahaan_persen, 2, ',', '.') ?? '-' }}%</td>
                                        <td>Rp {{ number_format($data->jkk_perusahaan_rupiah, 2, ',', '.') ?? '-' }}</td>
                                        <td>{{ number_format($data->jht_perusahaan_persen, 2, ',', '.') ?? '-' }}%</td>
                                        <td>Rp {{ number_format($data->jht_perusahaan_rupiah, 2, ',', '.') ?? '-' }}</td>
                                        <td>{{ number_format($data->bpjs_kes_perusahaan_persen, 2, ',', '.') ?? '-' }}%
                                        </td>

                                        <td>{{ number_format($data->jp_pegawai_persen, 2, ',', '.') ?? '-' }}%</td>
                                        <td>Rp {{ number_format($data->jp_pegawai_rupiah, 2, ',', '.') ?? '-' }}</td>
                                        <td>{{ number_format($data->jht_pegawai_persen, 2, ',', '.') ?? '-' }}%</td>
                                        <td>Rp {{ number_format($data->jht_pegawai_rupiah, 2, ',', '.') ?? '-' }}</td>
                                        <td>{{ number_format($data->bpjs_kes_pegawai_persen, 2, ',', '.') ?? '-' }}%</td>

                                        <td>Rp {{ number_format($data->potongan_koperasi, 2, ',', '.') ?? '-' }}</td>
                                        <td>Rp {{ number_format($data->potongan_bazis, 2, ',', '.') ?? '-' }}</td>
                                        <td>Rp {{ number_format($data->dplk_persero, 2, ',', '.') ?? '-' }}</td>
                                        <td>{{ number_format($data->dplk_dibayar_pegawai_persen, 2, ',', '.') ?? '-' }}%
                                        </td>
                                        <td>Rp {{ number_format($data->pot_dplk_pribadi, 2, ',', '.') ?? '-' }}</td>
                                        <td>Rp {{ number_format($data->cop_kendaraan, 2, ',', '.') ?? '-' }}</td>
                                        <td>Rp {{ number_format($data->iuran_peserta, 2, ',', '.') ?? '-' }}</td>
                                        <td>Rp {{ number_format($data->potongan_brpr, 2, ',', '.') ?? '-' }}</td>
                                        <td>Rp {{ number_format($data->sewa_mess, 2, ',', '.') ?? '-' }}</td>
                                        <td>Rp {{ number_format($data->potongan_qurban, 2, ',', '.') ?? '-' }}</td>
                                        <td>Rp {{ number_format($data->potongan_arisan, 2, ',', '.') ?? '-' }}</td>

                                        <td>{{ $data->pot_lainnya1_uraian ?? '-' }}</td>
                                        <td>Rp {{ number_format($data->pot_lainnya1_rupiah, 2, ',', '.') ?? '-' }}</td>
                                        <td>{{ $data->pot_lainnya2_uraian ?? '-' }}</td>
                                        <td>Rp {{ number_format($data->pot_lainnya2_rupiah, 2, ',', '.') ?? '-' }}</td>
                                        <td>{{ $data->pot_lainnya3_uraian ?? '-' }}</td>
                                        <td>Rp {{ number_format($data->pot_lainnya3_rupiah, 2, ',', '.') ?? '-' }}</td>
                                        <td>{{ $data->pot_lainnya4_uraian ?? '-' }}</td>
                                        <td>Rp {{ number_format($data->pot_lainnya4_rupiah, 2, ',', '.') ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">Tidak ada data Master Gaji yang ditemukan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{-- Pagination Laravel --}}
                    <div class="mt-3">
                        {{ $masterGaji->appends(request()->query())->links() }}
                    </div>
                </div>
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
