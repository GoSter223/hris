@extends('layout.master')

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/datatables-net/dataTables.bootstrap4.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/datatables-net-bs4/dataTables.bootstrap4.css') }}" rel="stylesheet" />
@endpush

@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Data SPT Masa</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Data SPT Masa</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap gap-2">
            @if (Auth::user()->hasAccessToMenu('data-pegawai', 'create') || Auth::user()->role === 'administrator')
                <a href="#" class="btn btn-success btn-icon-text mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="check-circle"></i>
                    Proses SPT Masa
                </a>
                <a href="#" class="btn btn-danger btn-icon-text mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="refresh-cw"></i>
                    Reset SPT Masa
                </a>
                <a href="#" class="btn btn-info btn-icon-text mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="download"></i>
                    Download SPT Masa
                </a>
            @endif
        </div>
    </div>

    @include('components.alert')

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Daftar SPT Masa</h6>
                    <div class="table-responsive">
                        <table id="dataTableExample" class="table table-striped table-bordered">
                            <thead class="thead-dark">
                                <tr class="hidden">
                                    <th rowspan="2" class="border px-2 py-1">nip</th>
                                    <th rowspan="2" class="border px-2 py-1">Nama Pegawai</th>
                                    <th rowspan="2" class="border px-2 py-1">Jabatan</th>
                                    <th rowspan="2" class="border px-2 py-1">Status</th>
                                    <th rowspan="2" class="border px-2 py-1">NPWP</th>
                                    <th rowspan="2" class="border px-2 py-1">No Urut</th>
                                    <th rowspan="2" class="border px-2 py-1">Bulan Pajak</th>
                                    <th rowspan="2" class="border px-2 py-1">BLTH Awal</th>
                                    <th rowspan="2" class="border px-2 py-1">BLTH Akhir</th>
                                    <th rowspan="2" class="border px-2 py-1">Jumlah Bulan</th>
                                    <th rowspan="2" class="border px-2 py-1 text-right">Gaji</th>
                                    <th rowspan="2" class="border px-2 py-1 text-right">Tunjangan PPh</th>
                                    <th rowspan="2" class="border px-2 py-1 text-right">Tunjangan Lainnya</th>
                                    <th rowspan="2" class="border px-2 py-1 text-right">Honorarium</th>
                                    <th rowspan="2" class="border px-2 py-1 text-right">Benefit</th>
                                    <th rowspan="2" class="border px-2 py-1 text-right">Natura</th>
                                    <th rowspan="2" class="border px-2 py-1 text-right">Beban PPh</th>

                                    <!-- Rutin Bulanan -->
                                    <th colspan="3" class="border px-2 py-1 text-center">Rutin (Bulan)</th>

                                    <!-- Rutin Disetahunkan -->
                                    <th colspan="5" class="border px-2 py-1 text-center">Rutin (Disetahunkan)</th>

                                    <!-- Non Rutin -->
                                    <th rowspan="2" class="border px-2 py-1 text-right">Non Rutin</th>

                                    <!-- Total -->
                                    <th colspan="5" class="border px-2 py-1 text-center">Total (Rutin + Non Rutin)</th>

                                    <th rowspan="2" class="border px-2 py-1 text-right">Netto Masa Sebelumnya</th>
                                    <th rowspan="2" class="border px-2 py-1 text-right">Netto Untuk PKP</th>
                                    <th rowspan="2" class="border px-2 py-1 text-right">PTKP</th>
                                    <th rowspan="2" class="border px-2 py-1 text-right">PKP</th>
                                    <th rowspan="2" class="border px-2 py-1 text-right">PPh Setahun</th>
                                    <th rowspan="2" class="border px-2 py-1 text-right">PPh Sudah Dipotong</th>
                                    <th rowspan="2" class="border px-2 py-1 text-right">PPh Terutang Setahun</th>

                                    <!-- PPh Terutang Bulan Ini -->
                                    <th colspan="3" class="border px-2 py-1 text-center">PPh Terutang Bulan Ini</th>
                                </tr>

                                <!-- Sub Kolom -->
                                <tr class="hidden">
                                    <!-- Rutin Bulanan -->
                                    <th class="border px-2 py-1 text-right">Bruto</th>
                                    <th class="border px-2 py-1 text-right">B. Jabatan</th>
                                    <th class="border px-2 py-1 text-right">Iuran Pensiun</th>

                                    <!-- Rutin Disetahunkan -->
                                    <th class="border px-2 py-1 text-right">Bruto</th>
                                    <th class="border px-2 py-1 text-right">B. Jabatan</th>
                                    <th class="border px-2 py-1 text-right">Iuran Pensiun</th>
                                    <th class="border px-2 py-1 text-right">B. Pengangguran</th>
                                    <th class="border px-2 py-1 text-right">Netto</th>

                                    <!-- Total -->
                                    <th class="border px-2 py-1 text-right">Bruto</th>
                                    <th class="border px-2 py-1 text-right">B. Jabatan</th>
                                    <th class="border px-2 py-1 text-right">Iuran Pensiun</th>
                                    <th class="border px-2 py-1 text-right">B. Pengangguran</th>
                                    <th class="border px-2 py-1 text-right">Netto</th>

                                    <!-- PPh Terutang Bulan Ini -->
                                    <th class="border px-2 py-1 text-right">Rutin</th>
                                    <th class="border px-2 py-1 text-right">Non Rutin</th>
                                    <th class="border px-2 py-1 text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($riwayatKalkulasiPajak as $i => $data)
                                    <tr>
                                        <td class="border px-2 py-1">{{ $data->nip }}</td>
                                        <td class="border px-2 py-1">{{ $data->nama_pegawai }}</td>
                                        <td class="border px-2 py-1">{{ $data->jabatan }}</td>
                                        <td class="border px-2 py-1">{{ $data->status }}</td>
                                        <td class="border px-2 py-1">{{ $data->npwp }}</td>
                                        <td class="border px-2 py-1">{{ $data->nomor_urut }}</td>
                                        <td class="border px-2 py-1">{{ $data->bulan_pajak }}</td>
                                        <td class="border px-2 py-1">{{ $data->blth_awal }}</td>
                                        <td class="border px-2 py-1">{{ $data->blth_akhir }}</td>
                                        <td class="border px-2 py-1">{{ $data->jumlah_bulan }}</td>

                                        <!-- Format uang pakai number_format -->
                                        <td class="border px-2 py-1 text-right">
                                            {{ number_format($data->gaji, 2, ',', '.') }}</td>
                                        <td class="border px-2 py-1 text-right">
                                            {{ number_format($data->tunjangan_pph, 2, ',', '.') }}</td>
                                        <td class="border px-2 py-1 text-right">
                                            {{ number_format($data->tunjangan_lainnya, 2, ',', '.') }}</td>
                                        <td class="border px-2 py-1 text-right">
                                            {{ number_format($data->honorarium, 2, ',', '.') }}</td>
                                        <td class="border px-2 py-1 text-right">
                                            {{ number_format($data->benefit, 2, ',', '.') }}</td>
                                        <td class="border px-2 py-1 text-right">
                                            {{ number_format($data->natura, 2, ',', '.') }}</td>
                                        <td class="border px-2 py-1 text-right">
                                            {{ number_format($data->beban_pph, 2, ',', '.') }}</td>

                                        <!-- Rutin (Bulan) -->
                                        <td class="border px-2 py-1 text-right">
                                            {{ number_format($data->rutin_bruto_bulan, 2, ',', '.') }}</td>
                                        <td class="border px-2 py-1 text-right">
                                            {{ number_format($data->rutin_biaya_jabatan_bulan, 2, ',', '.') }}</td>
                                        <td class="border px-2 py-1 text-right">
                                            {{ number_format($data->rutin_iuran_pensiun_bulan, 2, ',', '.') }}</td>

                                        <!-- Rutin (Disetahunkan) -->
                                        <td class="border px-2 py-1 text-right">
                                            {{ number_format($data->rutin_bruto_disetahunkan, 2, ',', '.') }}</td>
                                        <td class="border px-2 py-1 text-right">
                                            {{ number_format($data->rutin_biaya_jabatan_disetahunkan, 2, ',', '.') }}</td>
                                        <td class="border px-2 py-1 text-right">
                                            {{ number_format($data->rutin_iuran_pensiun_disetahunkan, 2, ',', '.') }}</td>
                                        <td class="border px-2 py-1 text-right">
                                            {{ number_format($data->rutin_biaya_pengangguran_disetahunkan, 2, ',', '.') }}
                                        </td>
                                        <td class="border px-2 py-1 text-right">
                                            {{ number_format($data->rutin_netto_disetahunkan, 2, ',', '.') }}</td>

                                        <!-- Non Rutin -->
                                        <td class="border px-2 py-1 text-right">
                                            {{ number_format($data->penghasilan_non_rutin, 2, ',', '.') }}</td>

                                        <!-- Total (Rutin + Non Rutin) -->
                                        <td class="border px-2 py-1 text-right">
                                            {{ number_format($data->total_bruto, 2, ',', '.') }}</td>
                                        <td class="border px-2 py-1 text-right">
                                            {{ number_format($data->total_biaya_jabatan, 2, ',', '.') }}</td>
                                        <td class="border px-2 py-1 text-right">
                                            {{ number_format($data->total_iuran_pensiun, 2, ',', '.') }}</td>
                                        <td class="border px-2 py-1 text-right">
                                            {{ number_format($data->total_biaya_pengangguran, 2, ',', '.') }}</td>
                                        <td class="border px-2 py-1 text-right">
                                            {{ number_format($data->total_netto, 2, ',', '.') }}</td>

                                        <td class="border px-2 py-1 text-right">
                                            {{ number_format($data->netto_masa_sebelumnya, 2, ',', '.') }}</td>
                                        <td class="border px-2 py-1 text-right">
                                            {{ number_format($data->netto_untuk_pkp, 2, ',', '.') }}</td>
                                        <td class="border px-2 py-1 text-right">
                                            {{ number_format($data->ptkp, 2, ',', '.') }}</td>
                                        <td class="border px-2 py-1 text-right">
                                            {{ number_format($data->pkp, 2, ',', '.') }}</td>
                                        <td class="border px-2 py-1 text-right">
                                            {{ number_format($data->pph_setahun, 2, ',', '.') }}</td>
                                        <td class="border px-2 py-1 text-right">
                                            {{ number_format($data->pph_sudah_dipotong, 2, ',', '.') }}</td>
                                        <td class="border px-2 py-1 text-right">
                                            {{ number_format($data->pph_terutang_setahun, 2, ',', '.') }}</td>

                                        <!-- PPh Terutang Bulan Ini -->
                                        <td class="border px-2 py-1 text-right">
                                            {{ number_format($data->pph_terutang_rutin_bulan_ini, 2, ',', '.') }}</td>
                                        <td class="border px-2 py-1 text-right">
                                            {{ number_format($data->pph_terutang_non_rutin_bulan_ini, 2, ',', '.') }}</td>
                                        <td class="border px-2 py-1 text-right">
                                            {{ number_format($data->pph_terutang_total_bulan_ini, 2, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="21" class="text-center py-4">
                                            <div class="text-muted">
                                                <i data-feather="inbox" class="mb-2"
                                                    style="width: 48px; height: 48px;"></i>
                                                <p class="mb-0">Tidak ada data SPT Masa</p>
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
                "lengthMenu": [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, "Semua"]
                ],
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
                },
                "scrollX": true,
                "scrollY": "60vh",
                "scrollCollapse": true,
                "responsive": true,
                "order": [
                    [2, "asc"]
                ], // Sort by nama column
                "columnDefs": [{
                        "orderable": false,
                        "targets": 0
                    }, // Aksi column
                    {
                        "width": "120px",
                        "targets": 0
                    }, // Aksi column width
                    {
                        "width": "100px",
                        "targets": [3, 4, 5, 9, 11, 12, 13, 14, 15, 16, 17, 18]
                    }, // Fixed width for compact columns
                    {
                        "width": "80px",
                        "targets": [2, 6, 7, 8, 10, 19, 20]
                    } // Smaller width for other columns
                ]
            });
        });
    </script>
@endpush
