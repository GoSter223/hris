@extends('layout.master')

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/datatables-net/dataTables.bootstrap4.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/datatables-net-bs4/dataTables.bootstrap4.css') }}" rel="stylesheet" />
@endpush

@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Data Izin</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Data Izin</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            <div class="dropdown me-2">
                <button class="btn btn-outline-primary dropdown-toggle" type="button" id="filterDropdown" data-bs-toggle="dropdown">
                    <i data-feather="filter"></i> Filter Status
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{ route('izin.index') }}">Semua</a></li>
                    <li><a class="dropdown-item" href="{{ route('izin.index', ['status' => 'pending']) }}">Pending</a></li>
                    <li><a class="dropdown-item" href="{{ route('izin.index', ['status' => 'approved']) }}">Disetujui</a></li>
                    <li><a class="dropdown-item" href="{{ route('izin.index', ['status' => 'rejected']) }}">Ditolak</a></li>
                </ul>
            </div>
            
            <a href="{{ route('izin.create') }}" class="btn btn-primary btn-icon-text mb-2 mb-md-0">
                <i class="btn-icon-prepend" data-feather="plus"></i>
                Ajukan Izin
            </a>
        </div>
    </div>

    @include('components.alert')

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Daftar Pengajuan Izin</h6>
                    <div class="table-responsive">
                        <table id="dataTableExample" class="table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>NIP</th>
                                    <th>Nama Pegawai</th>
                                    <th>Jenis Izin</th>
                                    <th>Tanggal</th>
                                    <th>Hari</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($izin as $index => $item)
                                <tr>
                                    <td>{{ $izin->firstItem() + $index }}</td>
                                    <td>{{ $item->nip }}</td>
                                    <td>{{ $item->pegawai->name ?? '-' }}</td>
                                    <td>
                                        <span class="badge bg-info text-dark">
                                            {{ ucwords(str_replace('_', ' ', $item->jenis_izin)) }}
                                        </span>
                                    </td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($item->tgl_awal)->format('d/m/Y') }}
                                        @if($item->tgl_awal !== $item->tgl_akhir)
                                            - {{ \Carbon\Carbon::parse($item->tgl_akhir)->format('d/m/Y') }}
                                        @endif
                                    </td>
                                    <td>{{ $item->hari }} hari</td>
                                    <td>
                                        @php
                                            $status = $item->status;
                                            $badgeClass = match($status) {
                                                'pending' => 'badge-warning',
                                                'partial_approved' => 'badge-info',
                                                'approved' => 'badge-success',
                                                'rejected' => 'badge-danger',
                                                default => 'badge-secondary'
                                            };
                                            $statusText = match($status) {
                                                'pending' => 'Menunggu',
                                                'partial_approved' => 'Sebagian Disetujui',
                                                'approved' => 'Disetujui',
                                                'rejected' => 'Ditolak',
                                                default => 'Unknown'
                                            };
                                        @endphp
                                        @php
                                            $badgeClassMap = [
                                                'badge-warning' => 'bg-warning text-dark',
                                                'badge-info' => 'bg-info text-dark',
                                                'badge-success' => 'bg-success',
                                                'badge-danger' => 'bg-danger',
                                                'badge-secondary' => 'bg-secondary',
                                            ];
                                            $finalBadgeClass = $badgeClassMap[$badgeClass] ?? 'bg-secondary';
                                        @endphp
                                        <span class="badge {{ $finalBadgeClass }}">{{ $statusText }}</span>
                                    </td>
                                    <td>
                                        <div class="dropdown">
                                            <button class="btn btn-outline-primary dropdown-toggle btn-sm" type="button" data-bs-toggle="dropdown">
                                                <i data-feather="more-horizontal"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="{{ route('izin.show', $item->id) }}">
                                                    <i data-feather="eye"></i> Detail
                                                </a></li>
                                                
                                                @if($item->eviden)
                                                <li><a class="dropdown-item" href="{{ route('izin.file', $item->id) }}" target="_blank">
                                                    <i data-feather="download"></i> Download Bukti
                                                </a></li>
                                                @endif

                                                @if(auth()->user()->nip === $item->nip && $item->approve1 === '0' && $item->approve2 === '0')
                                                <li><a class="dropdown-item" href="{{ route('izin.edit', $item->id) }}">
                                                    <i data-feather="edit"></i> Edit
                                                </a></li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <form action="{{ route('izin.destroy', $item->id) }}" method="POST" class="d-inline" 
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
                                                    <button class="dropdown-item text-success" onclick="approveIzin({{ $item->id }}, 1)">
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
                                                    <button class="dropdown-item text-success" onclick="approveIzin({{ $item->id }}, 2)">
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
                                    <td colspan="8" class="text-center">Tidak ada data izin</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-3">
                        {{ $izin->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Reject -->
    <div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="rejectModalLabel">Tolak Pengajuan Izin</h5>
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
                // SEARCH - Add the placeholder for Search and Turn this into in-line form control
                var search_input = datatable.closest('.dataTables_wrapper').find('div[id$=_filter] input');
                search_input.attr('placeholder', 'Search');
                search_input.removeClass('form-control-sm');
                // LENGTH - Inline-Form control
                var length_sel = datatable.closest('.dataTables_wrapper').find('div[id$=_length] select');
                length_sel.removeClass('form-control-sm');
            });
        });

        let currentIzinId = null;
        let currentLevel = null;

        function approveIzin(izinId, level) {
            if (confirm('Yakin ingin menyetujui pengajuan izin ini?')) {
                fetch(`/izin/${izinId}/approve${level}`, {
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

        function showRejectModal(izinId, level) {
            currentIzinId = izinId;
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

            fetch(`/izin/${currentIzinId}/reject${currentLevel}`, {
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
