@extends('layout.master')

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/datatables-net/dataTables.bootstrap4.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/datatables-net-bs4/dataTables.bootstrap4.css') }}" rel="stylesheet" />
@endpush

@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Data Beban PPh</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Data Beban PPh</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap gap-2">
            @if (Auth::user()->hasAccessToMenu('data-pegawai', 'create') || Auth::user()->role === 'administrator')
                <a href="#" class="btn btn-success btn-icon-text mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="check-circle"></i>
                    Proses Beban PPh
                </a>
                <a href="#" class="btn btn-danger btn-icon-text mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="refresh-cw"></i>
                    Reset Beban PPh
                </a>
                <a href="#" class="btn btn-info btn-icon-text mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="download"></i>
                    Download Beban PPh
                </a>
            @endif
        </div>
    </div>

    @include('components.alert')

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Daftar Beban PPh</h6>
                    <div class="table-responsive">
                        <table id="dataTableExample" class="table table-striped table-bordered">
                            <thead class="thead-dark">
                                <tr>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">No</th>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">Nama Pegawai</th>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">KPP</th>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">Tahun Pajak</th>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">Bulan Pajak</th>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">Tipe Kalkulasi</th>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">Nomor Urut</th>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">Gaji</th>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">Tunjangan PPh</th>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">Tunjangan Lainnya</th>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">Honorarium</th>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">Benefit</th>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">Natura</th>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">Non Rutin</th>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">Rutin (Bulan) - Bruto</th>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">Rutin (Bulan) - B. Jabatan</th>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">Rutin (Bulan) - Iuran Pensiun</th>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">Rutin (Disetahunkan) - Bruto</th>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">Rutin (Disetahunkan) - B. Jabatan
                                    </th>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">Rutin (Disetahunkan) - Iuran
                                        Pensiun</th>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">Rutin (Disetahunkan) - B.
                                        Pengangguran</th>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">Rutin (Disetahunkan) - Netto</th>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">Total Bruto</th>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">Total B. Jabatan</th>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">Total Iuran Pensiun</th>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">Total B. Pengangguran</th>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">Total Netto</th>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">Netto Masa Sebelumnya</th>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">Netto Untuk PKP</th>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">PTKP</th>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">PKP</th>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">PPH Setahun</th>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">PPH Sudah Dipotong</th>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">PPH Terutang Setahun</th>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">PPH Terutang (Rutin)</th>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">PPH Terutang (Non Rutin)</th>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">PPH Terutang (Total)</th>
                                    <th class="px-3 py-2 text-left text-sm font-semibold">Beban PPh</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($riwayatKalkulasiPajak as $i => $data)
                                    <tr>
                                        <td class="px-3 py-2 text-sm">{{ $i + 1 }}</td>
                                        <td class="px-2 py-1 border">{{ $data->nama_pegawai }}</td>
                                        <td class="px-2 py-1 border">{{ $data->kpp_id }}</td>
                                        <td class="px-2 py-1 border">{{ $data->tahun_pajak }}</td>
                                        <td class="px-2 py-1 border">{{ $data->bulan_pajak }}</td>
                                        <td class="px-2 py-1 border">{{ $data->tipe_kalkulasi }}</td>
                                        <td class="px-2 py-1 border">{{ $data->nomor_urut }}</td>

                                        {{-- Uang --}}
                                        <td class="px-2 py-1 border text-right">
                                            {{ number_format($data->gaji, 2, ',', '.') }}</td>
                                        <td class="px-2 py-1 border text-right">
                                            {{ number_format($data->tunjangan_pph, 2, ',', '.') }}</td>
                                        <td class="px-2 py-1 border text-right">
                                            {{ number_format($data->tunjangan_lainnya, 2, ',', '.') }}</td>
                                        <td class="px-2 py-1 border text-right">
                                            {{ number_format($data->honorarium, 2, ',', '.') }}</td>
                                        <td class="px-2 py-1 border text-right">
                                            {{ number_format($data->benefit, 2, ',', '.') }}</td>
                                        <td class="px-2 py-1 border text-right">
                                            {{ number_format($data->natura, 2, ',', '.') }}</td>
                                        <td class="px-2 py-1 border text-right">
                                            {{ number_format($data->penghasilan_non_rutin, 2, ',', '.') }}</td>

                                        {{-- Rutin Bulan --}}
                                        <td class="px-2 py-1 border text-right">
                                            {{ number_format($data->rutin_bruto_bulan, 2, ',', '.') }}</td>
                                        <td class="px-2 py-1 border text-right">
                                            {{ number_format($data->rutin_biaya_jabatan_bulan, 2, ',', '.') }}</td>
                                        <td class="px-2 py-1 border text-right">
                                            {{ number_format($data->rutin_iuran_pensiun_bulan, 2, ',', '.') }}</td>

                                        {{-- Rutin Disetahunkan --}}
                                        <td class="px-2 py-1 border text-right">
                                            {{ number_format($data->rutin_bruto_disetahunkan, 2, ',', '.') }}</td>
                                        <td class="px-2 py-1 border text-right">
                                            {{ number_format($data->rutin_biaya_jabatan_disetahunkan, 2, ',', '.') }}</td>
                                        <td class="px-2 py-1 border text-right">
                                            {{ number_format($data->rutin_iuran_pensiun_disetahunkan, 2, ',', '.') }}</td>
                                        <td class="px-2 py-1 border text-right">
                                            {{ number_format($data->rutin_biaya_pengangguran_disetahunkan, 2, ',', '.') }}
                                        </td>
                                        <td class="px-2 py-1 border text-right">
                                            {{ number_format($data->rutin_netto_disetahunkan, 2, ',', '.') }}</td>

                                        {{-- Total --}}
                                        <td class="px-2 py-1 border text-right">
                                            {{ number_format($data->total_bruto, 2, ',', '.') }}</td>
                                        <td class="px-2 py-1 border text-right">
                                            {{ number_format($data->total_biaya_jabatan, 2, ',', '.') }}</td>
                                        <td class="px-2 py-1 border text-right">
                                            {{ number_format($data->total_iuran_pensiun, 2, ',', '.') }}</td>
                                        <td class="px-2 py-1 border text-right">
                                            {{ number_format($data->total_biaya_pengangguran, 2, ',', '.') }}</td>
                                        <td class="px-2 py-1 border text-right">
                                            {{ number_format($data->total_netto, 2, ',', '.') }}</td>

                                        {{-- Lanjutan --}}
                                        <td class="px-2 py-1 border text-right">
                                            {{ number_format($data->netto_masa_sebelumnya, 2, ',', '.') }}</td>
                                        <td class="px-2 py-1 border text-right">
                                            {{ number_format($data->netto_untuk_pkp, 2, ',', '.') }}</td>
                                        <td class="px-2 py-1 border text-right">
                                            {{ number_format($data->ptkp, 2, ',', '.') }}</td>
                                        <td class="px-2 py-1 border text-right">
                                            {{ number_format($data->pkp, 2, ',', '.') }}</td>
                                        <td class="px-2 py-1 border text-right">
                                            {{ number_format($data->pph_setahun, 2, ',', '.') }}</td>
                                        <td class="px-2 py-1 border text-right">
                                            {{ number_format($data->pph_sudah_dipotong, 2, ',', '.') }}</td>
                                        <td class="px-2 py-1 border text-right">
                                            {{ number_format($data->pph_terutang_setahun, 2, ',', '.') }}</td>
                                        <td class="px-2 py-1 border text-right">
                                            {{ number_format($data->pph_terutang_rutin_bulan_ini, 2, ',', '.') }}</td>
                                        <td class="px-2 py-1 border text-right">
                                            {{ number_format($data->pph_terutang_non_rutin_bulan_ini, 2, ',', '.') }}</td>
                                        <td class="px-2 py-1 border text-right">
                                            {{ number_format($data->pph_terutang_total_bulan_ini, 2, ',', '.') }}</td>
                                        <td class="px-2 py-1 border text-right font-semibold text-blue-600">
                                            {{ number_format($data->beban_pph, 2, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="21" class="text-center py-4">
                                            <div class="text-muted">
                                                <i data-feather="inbox" class="mb-2"
                                                    style="width: 48px; height: 48px;"></i>
                                                <p class="mb-0">Tidak ada data beban PPh</p>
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
