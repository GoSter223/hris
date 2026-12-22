@extends('layout.master')

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/datatables-net/dataTables.bootstrap4.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/datatables-net-bs4/dataTables.bootstrap4.css') }}" rel="stylesheet" />
@endpush

@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Data Cuti</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Data Cuti</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            <div class="dropdown me-2">
                <button class="btn btn-outline-primary dropdown-toggle" type="button" id="filterDropdown" data-bs-toggle="dropdown">
                    <i data-feather="filter"></i> Filter Status
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{ route('cuti.index') }}">Semua</a></li>
                    <li><a class="dropdown-item" href="{{ route('cuti.index', ['status' => 'pending']) }}">Pending</a></li>
                    <li><a class="dropdown-item" href="{{ route('cuti.index', ['status' => 'approved']) }}">Disetujui</a></li>
                    <li><a class="dropdown-item" href="{{ route('cuti.index', ['status' => 'rejected']) }}">Ditolak</a></li>
                </ul>
            </div>
            
            <a href="{{ route('cuti.create') }}" class="btn btn-primary btn-icon-text mb-2 mb-md-0">
                <i class="btn-icon-prepend" data-feather="plus"></i>
                Ajukan Cuti
            </a>
        </div>
    </div>

    @include('components.alert')

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Daftar Pengajuan Cuti</h6>
                    <div class="table-responsive">
                        <table id="dataTableExample" class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nama Pegawai</th>
                                    <th>Jenis Cuti</th>
                                    <th>Tanggal</th>
                                    <th>Hari</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($cuti as $key => $item)
                                    <tr>
                                        <td>{{ $cuti->firstItem() + $key }}</td>
                                        <td>
                                            <div>
                                                <strong>{{ $item->pegawai->name ?? 'N/A' }}</strong><br>
                                                <small class="text-muted">{{ $item->nip }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary">{{ $item->jenisCuti->nama_cuti ?? $item->jenis_cuti }}</span>
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $item->tgl_awal->format('d/m/Y') }}</strong> - 
                                                <strong>{{ $item->tgl_akhir->format('d/m/Y') }}</strong><br>
                                                <small class="text-muted">Diajukan: {{ $item->tgl_pengajuan->format('d/m/Y') }}</small>
                                            </div>
                                        </td>
                                        <td>{{ $item->hari }} hari</td>
                                        <td>
                                            @php
                                                $status = 'pending';
                                                if ($item->approve1 == '1' || $item->approve2 == '1') {
                                                    $status = 'rejected';
                                                } elseif ($item->approve1 == '2' && $item->approve2 == '2') {
                                                    $status = 'approved';
                                                } elseif ($item->approve1 == '2' && $item->approve2 == '0') {
                                                    $status = 'partial_approved';
                                                }
                                            @endphp
                                            
                                            @if($status == 'pending')
                                                <span class="badge bg-warning text-dark">Menunggu</span>
                                            @elseif($status == 'approved')
                                                <span class="badge bg-success">Disetujui</span>
                                            @elseif($status == 'rejected')
                                                <span class="badge bg-danger">Ditolak</span>
                                            @elseif($status == 'partial_approved')
                                                <span class="badge bg-info">Sebagian Disetujui</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="dropdown">
                                                <button class="btn btn-outline-primary dropdown-toggle btn-sm" type="button" data-bs-toggle="dropdown">
                                                    <i data-feather="more-horizontal"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="{{ route('cuti.show', $item->id) }}">
                                                        <i data-feather="eye"></i> Detail
                                                    </a></li>
                                                    
                                                    @if(auth()->user()->nip === $item->nip && $item->approve1 === '0' && $item->approve2 === '0')
                                                    <li><a class="dropdown-item" href="{{ route('cuti.edit', $item->id) }}">
                                                        <i data-feather="edit"></i> Edit
                                                    </a></li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <form action="{{ route('cuti.destroy', $item->id) }}" method="POST" class="d-inline" 
                                                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                            @csrf @method('DELETE')
                                                            <button type="submit" class="dropdown-item text-danger">
                                                                <i data-feather="trash-2"></i> Hapus
                                                            </button>
                                                        </form>
                                                    </li>
                                                    @endif

                                                    @if(auth()->user()->nip === $item->approval1 && $item->approve1 === '0')
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <button class="dropdown-item text-success" onclick="approveCuti({{ $item->id }}, 1)">
                                                            <i data-feather="check"></i> Setujui (Level 1)
                                                        </button>
                                                    </li>
                                                    <li>
                                                        <button class="dropdown-item text-danger" onclick="showRejectModal({{ $item->id }}, 1)">
                                                            <i data-feather="x"></i> Tolak (Level 1)
                                                        </button>
                                                    </li>
                                                    @endif

                                                    @if(auth()->user()->nip === $item->approval2 && $item->approve1 === '2' && $item->approve2 === '0')
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <button class="dropdown-item text-success" onclick="approveCuti({{ $item->id }}, 2)">
                                                            <i data-feather="check"></i> Setujui (Level 2)
                                                        </button>
                                                    </li>
                                                    <li>
                                                        <button class="dropdown-item text-danger" onclick="showRejectModal({{ $item->id }}, 2)">
                                                            <i data-feather="x"></i> Tolak (Level 2)
                                                        </button>
                                                    </li>
                                                    @endif
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">Tidak ada data cuti</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    @if($cuti->hasPages())
                        <div class="mt-3">
                            {{ $cuti->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Reject -->
    <div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="rejectModalLabel">Tolak Pengajuan Cuti</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="rejectForm">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="alasan_reject" class="form-label">Alasan Penolakan</label>
                            <textarea class="form-control" id="alasan_reject" name="alasan_reject" rows="3" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Tolak Pengajuan</button>
                    </div>
                </form>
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
        $(function() {
            $('#dataTableExample').DataTable({
                "aLengthMenu": [
                    [10, 30, 50, -1],
                    [10, 30, 50, "All"]
                ],
                "iDisplayLength": 10,
                "language": {
                    search: ""
                }
            });
            $('#dataTableExample').each(function() {
                var datatable = $(this);
                var search_input = datatable.closest('.dataTables_wrapper').find('div[id$=_filter] input');
                search_input.attr('placeholder', 'Search...');
                search_input.removeClass('form-control-sm');
                var length_sel = datatable.closest('.dataTables_wrapper').find('div[id$=_length] select');
                length_sel.removeClass('form-control-sm');
            });
        });

        let currentCutiId = null;
        let currentLevel = null;

        function approveCuti(cutiId, level) {
            if (confirm('Yakin ingin menyetujui pengajuan cuti ini?')) {
                fetch(`/cuti/${cutiId}/approve${level}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        location.reload();
                    } else {
                        alert(data.message || 'Terjadi kesalahan');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan sistem');
                });
            }
        }

        function showRejectModal(cutiId, level) {
            currentCutiId = cutiId;
            currentLevel = level;
            $('#alasan_reject').val('');
            $('#rejectModal').modal('show');
        }

        $('#rejectForm').submit(function(e) {
            e.preventDefault();
            
            const alasanReject = $('#alasan_reject').val();
            
            if (!alasanReject.trim()) {
                alert('Alasan penolakan harus diisi');
                return;
            }

            fetch(`/cuti/${currentCutiId}/reject${currentLevel}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    alasan_reject: alasanReject
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    $('#rejectModal').modal('hide');
                    location.reload();
                } else {
                    alert(data.message || 'Terjadi kesalahan');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan sistem');
            });
        });

        // Initialize feather icons
        feather.replace();
    </script>
@endpush
