@extends('layout.master')

@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('izin.index') }}">Data Izin</a></li>
            <li class="breadcrumb-item active" aria-current="page">Detail Izin</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Detail Pengajuan Izin</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            <a href="{{ route('izin.index') }}" class="btn btn-outline-primary btn-icon-text me-2">
                <i class="btn-icon-prepend" data-feather="arrow-left"></i>
                Kembali
            </a>
            
            @if($izin->status == 'pending' && (Auth::user()->nip == $izin->nip || Auth::user()->role == 'administrator'))
                <a href="{{ route('izin.edit', $izin->id) }}" class="btn btn-warning btn-icon-text me-2">
                    <i class="btn-icon-prepend" data-feather="edit"></i>
                    Edit
                </a>
            @endif
        </div>
    </div>

    @include('components.alert')

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Informasi Pengajuan</h6>
                    
                    <div class="row mb-3">
                        <div class="col-sm-3"><strong>Nama Pegawai:</strong></div>
                        <div class="col-sm-9">{{ $izin->pegawai->name ?? 'N/A' }}</div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-sm-3"><strong>NIP:</strong></div>
                        <div class="col-sm-9">{{ $izin->nip }}</div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-sm-3"><strong>Jenis Izin:</strong></div>
                        <div class="col-sm-9">
                            <span class="badge bg-info text-dark">{{ ucfirst(str_replace('_', ' ', $izin->jenis_izin)) }}</span>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-sm-3"><strong>Tanggal Pengajuan:</strong></div>
                        <div class="col-sm-9">{{ $izin->tgl_pengajuan->format('d F Y') }}</div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-sm-3"><strong>Periode Izin:</strong></div>
                        <div class="col-sm-9">
                            {{ $izin->tgl_awal->format('d F Y') }} - {{ $izin->tgl_akhir->format('d F Y') }}
                            <br><small class="text-muted">({{ $izin->hari }} hari kerja)</small>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-sm-3"><strong>Alasan Izin:</strong></div>
                        <div class="col-sm-9">{{ $izin->alasan_izin }}</div>
                    </div>
                    
                    @if($izin->eviden)
                        <div class="row mb-3">
                            <div class="col-sm-3"><strong>File Bukti:</strong></div>
                            <div class="col-sm-9">
                                <a href="{{ route('izin.file', $izin->id) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i data-feather="download"></i> Lihat/Download File
                                </a>
                                <small class="text-muted d-block mt-1">{{ basename($izin->eviden) }}</small>
                            </div>
                        </div>
                    @endif
                    
                    <div class="row mb-3">
                        <div class="col-sm-3"><strong>Status:</strong></div>
                        <div class="col-sm-9">
                            @if($izin->status == 'pending')
                                <span class="badge bg-warning text-dark">Menunggu Persetujuan</span>
                            @elseif($izin->status == 'approved')
                                <span class="badge bg-success">Disetujui</span>
                            @elseif($izin->status == 'rejected')
                                <span class="badge bg-danger">Ditolak</span>
                            @elseif($izin->status == 'partial_approved')
                                <span class="badge bg-info text-dark">Sebagian Disetujui</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Status Persetujuan</h6>
                    
                    <!-- Approval Level 1 -->
                    <div class="d-flex align-items-start mb-3">
                        <div class="me-3">
                            @if($izin->approve1 == '0')
                                <div class="badge badge-warning rounded-pill">1</div>
                            @elseif($izin->approve1 == '1')
                                <div class="badge badge-danger rounded-pill">1</div>
                            @elseif($izin->approve1 == '2')
                                <div class="badge badge-success rounded-pill">1</div>
                            @endif
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1">Persetujuan Level 1</h6>
                            <p class="mb-1"><strong>{{ $izin->approver1->name ?? 'N/A' }}</strong></p>
                            <small class="text-muted">{{ $izin->approval1 ?? 'N/A' }}</small>
                            
                            @if($izin->approve1 == '0')
                                <p class="mb-0"><small class="text-warning">Menunggu persetujuan</small></p>
                            @elseif($izin->approve1 == '1')
                                <p class="mb-0"><small class="text-danger">Ditolak pada {{ $izin->tgl_approve1?->format('d/m/Y') }}</small></p>
                                @if($izin->alasan_reject1)
                                    <p class="mb-0"><small><strong>Alasan:</strong> {{ $izin->alasan_reject1 }}</small></p>
                                @endif
                            @elseif($izin->approve1 == '2')
                                <p class="mb-0"><small class="text-success">Disetujui pada {{ $izin->tgl_approve1?->format('d/m/Y') }}</small></p>
                            @endif
                        </div>
                    </div>
                    
                    <hr>
                    
                    <!-- Approval Level 2 -->
                    <div class="d-flex align-items-start mb-3">
                        <div class="me-3">
                            @if($izin->approve2 == '0')
                                <div class="badge badge-warning rounded-pill">2</div>
                            @elseif($izin->approve2 == '1')
                                <div class="badge badge-danger rounded-pill">2</div>
                            @elseif($izin->approve2 == '2')
                                <div class="badge badge-success rounded-pill">2</div>
                            @endif
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1">Persetujuan Level 2</h6>
                            <p class="mb-1"><strong>{{ $izin->approver2->name ?? 'N/A' }}</strong></p>
                            <small class="text-muted">{{ $izin->approval2 ?? 'N/A' }}</small>
                            
                            @if($izin->approve2 == '0')
                                @if($izin->approve1 == '2')
                                    <p class="mb-0"><small class="text-warning">Menunggu persetujuan</small></p>
                                @else
                                    <p class="mb-0"><small class="text-muted">Menunggu persetujuan level 1</small></p>
                                @endif
                            @elseif($izin->approve2 == '1')
                                <p class="mb-0"><small class="text-danger">Ditolak pada {{ $izin->tgl_approve2?->format('d/m/Y') }}</small></p>
                                @if($izin->alasan_reject2)
                                    <p class="mb-0"><small><strong>Alasan:</strong> {{ $izin->alasan_reject2 }}</small></p>
                                @endif
                            @elseif($izin->approve2 == '2')
                                <p class="mb-0"><small class="text-success">Disetujui pada {{ $izin->tgl_approve2?->format('d/m/Y') }}</small></p>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Action Buttons for Approvers -->
                    @if($izin->status == 'pending')
                        @if(Auth::user()->nip == $izin->approval1 && $izin->approve1 == '0')
                            <div class="mt-3">
                                <form action="{{ route('izin.approve', [$izin->id, 1]) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm" 
                                            onclick="return confirm('Yakin ingin menyetujui pengajuan ini?')">
                                        <i data-feather="check"></i> Setujui
                                    </button>
                                </form>
                                
                                <button class="btn btn-danger btn-sm" onclick="showRejectModal({{ $izin->id }}, 1)">
                                    <i data-feather="x"></i> Tolak
                                </button>
                            </div>
                        @endif
                        
                        @if(Auth::user()->nip == $izin->approval2 && $izin->approve1 == '2' && $izin->approve2 == '0')
                            <div class="mt-3">
                                <form action="{{ route('izin.approve', [$izin->id, 2]) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm" 
                                            onclick="return confirm('Yakin ingin menyetujui pengajuan ini?')">
                                        <i data-feather="check"></i> Setujui
                                    </button>
                                </form>
                                
                                <button class="btn btn-danger btn-sm" onclick="showRejectModal({{ $izin->id }}, 2)">
                                    <i data-feather="x"></i> Tolak
                                </button>
                            </div>
                        @endif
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
                    <h5 class="modal-title" id="rejectModalLabel">Tolak Pengajuan Izin</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="rejectForm" method="POST">
                    @csrf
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

@push('custom-scripts')
    <script>
        function showRejectModal(izinId, level) {
            const form = document.getElementById('rejectForm');
            form.action = `/izin/${izinId}/reject/${level}`;
            
            const modal = new bootstrap.Modal(document.getElementById('rejectModal'));
            modal.show();
        }
    </script>
@endpush
