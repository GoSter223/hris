@extends('layout.master')

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/datatables-net/dataTables.bootstrap4.css') }}" rel="stylesheet" />
    <style>
        /* Custom styling for table columns to prevent wrapping if too many */
        #dataTableExample thead th,
        #dataTableExample tbody td {
            white-space: nowrap;
        }

        .dataTables_wrapper .form-control {
            border-radius: .25rem;
            /* Bootstrap 4 default */
        }
    </style>
@endpush

@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ url('#') }}">Payroll</a></li>
            <li class="breadcrumb-item active" aria-current="page">Proses Payroll</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Data Proses Payroll</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            <button type="button" class="btn btn-warning btn-icon-text mb-2 mb-md-0 mr-2"
                id="downloadCollectivePayslipsBtn">
                <i class="btn-icon-prepend" data-feather="download"></i>
                Download Slip Kolektif
            </button>
            <a href="{{ route('proses-payroll.export', request()->query()) }}"
                class="btn btn-success btn-icon-text mb-2 mb-md-0">
                <i class="btn-icon-prepend" data-feather="download"></i>
                Export Excel
            </a>
        </div>
    </div>

    @include('components.alert')

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Daftar Proses Payroll</h6>

                    <form action="{{ route('proses-payroll.index') }}" method="GET" class="mb-4">
                        <div class="form-row align-items-end">
                            <div class="col-md-4 mb-2 mb-md-0">
                                <label for="search" class="sr-only">Cari</label>
                                <input type="text" name="search" id="search" class="form-control"
                                    placeholder="Cari NIP atau Nama..." value="{{ request('search') }}">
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
                            <div class="col-md-3 mb-2 mb-md-0">
                                <label for="bulan" class="sr-only">Bulan</label>
                                <select name="bulan" id="bulan" class="form-control">
                                    <option value="">Pilih Bulan</option>
                                    @foreach ($months as $num => $name)
                                        <option value="{{ $num }}"
                                            {{ request('bulan') == $num ? 'selected' : '' }}>{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary btn-block">Filter</button>
                                @if (request('search') || request('tahun') || request('bulan'))
                                    <a href="{{ route('proses-payroll.index') }}"
                                        class="btn btn-secondary btn-block mt-2">Reset</a>
                                @endif
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table id="dataTableExample" class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th rowspan="2"><input type="checkbox" id="selectAllPayslips"></th>
                                    <th rowspan="2">Slip Gaji</th>
                                    <th rowspan="2">NIP</th>
                                    <th rowspan="2">Nama</th>
                                    <th rowspan="2">Jenis</th>
                                    <th rowspan="2">Gaji Dasar</th>
                                    <th rowspan="2">Honorium</th>
                                    <th rowspan="2">Honorer</th>
                                    <th rowspan="2">Tarif Grade P1</th>
                                    <th rowspan="2">P2-1A</th>
                                    <th rowspan="2">P2-1B</th>
                                    <th rowspan="2">T.Lokasi</th>
                                    <th rowspan="2">T.Perumahan</th>
                                    <th rowspan="2">T.Transportasi</th>
                                    <th rowspan="2">Bantuan Pulsa</th>
                                    <th rowspan="2">T. Kompetensi</th>
                                    <th colspan="4">Tunjangan Lainnya</th>
                                    <th rowspan="2">Total Pendapatan</th>
                                    <th colspan="7">Benefit yang dibayar perusahaan</th>
                                    <th rowspan="2">Total Benefit</th>
                                    <th rowspan="2">Pendapatan + Benefit</th>
                                    <th colspan="13">Potongan Pegawai</th>
                                    <th colspan="4">Potongan Lainnya</th>
                                    <th rowspan="2">Total Potongan</th>
                                    <th rowspan="2">Jumlah Diterima</th>
                                    <th rowspan="2">NPWP</th>
                                    <th rowspan="2">KPP</th>
                                    <th rowspan="2">Bank</th>
                                    <th rowspan="2">Rekening</th>
                                    <th rowspan="2">Nama Payroll</th>
                                </tr>
                                <tr>
                                    <th>1</th>
                                    <th>2</th>
                                    <th>3</th>
                                    <th>4</th>
                                    <th>DPLK Persero</th>
                                    <th>DPLK Perusahaan</th>
                                    <th>JP</th>
                                    <th>JKM</th>
                                    <th>JKK</th>
                                    <th>JHT</th>
                                    <th>KES</th>
                                    <th>Koperasi</th>
                                    <th>Bazis</th>
                                    <th>DPLK Simponi</th>
                                    <th>DPLK Pribadi</th>
                                    <th>Cop Kendaraan</th>
                                    <th>Iuran Peserta</th>
                                    <th>BRPR</th>
                                    <th>Sewa Mess</th>
                                    <th>Qurban</th>
                                    <th>Arisan</th>
                                    <th>JP</th>
                                    <th>JHT</th>
                                    <th>KES</th>
                                    <th>1</th>
                                    <th>2</th>
                                    <th>3</th>
                                    <th>4</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($prosesPayroll as $data)
                                    <tr>
                                        <td>
                                            @if ($data->slip_gaji_path)
                                                <input type="checkbox" class="payslip-checkbox"
                                                    value="{{ $data->id }}">
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            @if ($data->slip_gaji_path)
                                                <a href="{{ route('proses-payroll.show', $data->id) }}" target="_blank"
                                                    class="btn btn-sm btn-info btn-icon" title="Lihat Slip Gaji">
                                                    <i data-feather="file-text"></i>
                                                </a>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $data->nip }}</td>
                                        <td>{{ $data->nama }}</td>
                                        <td>{{ $data->jenis ?? '-' }}</td>
                                        <td>Rp {{ number_format($data->gaji_dasar, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->honorium, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->honorer, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->tarif_grade_p1, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->p2_1a, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->p2_1b, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->t_lokasi, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->t_perumahan, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->t_transportasi, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->bantuan_pulsa, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->t_kompetensi, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->tunjangan1, 2, ',', '.') ?? '-' }}</td>
                                        <td>Rp {{ number_format($data->tunjangan2, 2, ',', '.') ?? '-' }}</td>
                                        <td>Rp {{ number_format($data->tunjangan3, 2, ',', '.') ?? '-' }}</td>
                                        <td>Rp {{ number_format($data->tunjangan4, 2, ',', '.') ?? '-' }}</td>
                                        <td>Rp {{ number_format($data->total_pendapatan, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->dplk_persero_benefit, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->dplk_perusahaan_benefit, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->jp_perusahaan_benefit, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->jkm_perusahaan_benefit, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->jkk_perusahaan_benefit, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->jht_perusahaan_benefit, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->kes_perusahaan_benefit, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->total_benefit, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->pendapatan_plus_benefit, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->potongan_koperasi, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->potongan_bazis, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->dplk_simponi, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->dplk_pribadi, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->cop_kendaraan, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->iuran_peserta, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->brpr, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->sewa_mess, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->qurban, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->arisan, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->jp_pegawai_potongan, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->jht_pegawai_potongan, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->kes_pegawai_potongan, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->potongan1, 2, ',', '.') ?? '-' }}</td>
                                        <td>Rp {{ number_format($data->potongan2, 2, ',', '.') ?? '-' }}</td>
                                        <td>Rp {{ number_format($data->potongan3, 2, ',', '.') ?? '-' }}</td>
                                        <td>Rp {{ number_format($data->potongan4, 2, ',', '.') ?? '-' }}</td>
                                        <td>Rp {{ number_format($data->total_potongan, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($data->jumlah_diterima, 2, ',', '.') }}</td>
                                        <td>{{ $data->npwp ?? '-' }}</td>
                                        <td>{{ $data->kpp ?? '-' }}</td>
                                        <td>{{ $data->bank ?? '-' }}</td>
                                        <td>{{ $data->rekening ?? '-' }}</td>
                                        <td>{{ $data->nama_payroll ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="50" class="text-center">Tidak ada data proses payroll yang
                                            ditemukan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $prosesPayroll->appends(request()->query())->links() }}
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
            if ($.fn.DataTable.isDataTable('#dataTableExample')) {
                $('#dataTableExample').DataTable().destroy();
            }

            $('#dataTableExample').DataTable({
                "paging": false, // Matikan paginasi bawaan
                "info": false, // Matikan informasi jumlah baris
                "searching": false, // Matikan pencarian bawaan
                "ordering": true, // Biarkan pengurutan kolom aktif
                "aLengthMenu": [
                    [10, 30, 50, -1],
                    [10, 30, 50, "All"]
                ],
                "iDisplayLength": 10,
                "language": {
                    search: ""
                }
            });

            $('#selectAllPayslips').on('click', function() {
                $('.payslip-checkbox').prop('checked', $(this).prop('checked'));
            });

            // Logic untuk tombol "Download Slip Kolektif"
            $('#downloadCollectivePayslipsBtn').on('click', function() {
                let selectedIds = [];
                $('.payslip-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                if (selectedIds.length === 0) {
                    alert('Silakan pilih setidaknya satu slip gaji untuk diunduh.');
                    return;
                }

                // Kirim ID yang dipilih ke endpoint download kolektif
                // Menggunakan form sementara untuk POST request agar file bisa diunduh
                let form = $(
                    '<form action="{{ route('proses-payroll.collective-download') }}" method="POST" style="display:none;"></form>'
                );
                form.append('<input type="hidden" name="_token" value="{{ csrf_token() }}">');
                selectedIds.forEach(function(id) {
                    form.append('<input type="hidden" name="payslip_ids[]" value="' + id + '">');
                });
                $('body').append(form);
                form.submit();
                form.remove(); // Hapus form setelah submit
            });
        });
    </script>
@endpush
