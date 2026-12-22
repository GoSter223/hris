<!-- Approval Modal Level 1 -->
<div class="modal fade" id="approveModal1" tabindex="-1" aria-labelledby="approveModal1Label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="approveModal1Label">Setujui Pengajuan Cuti (SDM)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('cuti.approve', [$item->id, 1]) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="approval1_note" class="form-label">Catatan (Opsional)</label>
                        <textarea class="form-control" id="approval1_note" name="note" rows="3" placeholder="Masukkan catatan persetujuan..."></textarea>
                    </div>
                    <div class="alert alert-info">
                        <i data-feather="info"></i>
                        Anda akan menyetujui pengajuan cuti ini sebagai SDM.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i data-feather="check"></i> Setujui
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Reject Modal Level 1 -->
<div class="modal fade" id="rejectModal1" tabindex="-1" aria-labelledby="rejectModal1Label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="rejectModal1Label">Tolak Pengajuan Cuti (SDM)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('cuti.reject', [$item->id, 1]) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="reject1_note" class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="reject1_note" name="note" rows="3" placeholder="Masukkan alasan penolakan..." required></textarea>
                    </div>
                    <div class="alert alert-warning">
                        <i data-feather="alert-triangle"></i>
                        Anda akan menolak pengajuan cuti ini sebagai SDM. Tindakan ini tidak dapat dibatalkan.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">
                        <i data-feather="x"></i> Tolak
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Approval Modal Level 2 -->
<div class="modal fade" id="approveModal2" tabindex="-1" aria-labelledby="approveModal2Label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="approveModal2Label">Setujui Pengajuan Cuti (Keuangan)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('cuti.approve', [$item->id, 2]) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="approval2_note" class="form-label">Catatan (Opsional)</label>
                        <textarea class="form-control" id="approval2_note" name="note" rows="3" placeholder="Masukkan catatan persetujuan..."></textarea>
                    </div>
                    <div class="alert alert-info">
                        <i data-feather="info"></i>
                        Anda akan menyetujui pengajuan cuti ini sebagai Keuangan.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i data-feather="check"></i> Setujui
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Reject Modal Level 2 -->
<div class="modal fade" id="rejectModal2" tabindex="-1" aria-labelledby="rejectModal2Label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="rejectModal2Label">Tolak Pengajuan Cuti (Keuangan)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('cuti.reject', [$item->id, 2]) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="reject2_note" class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="reject2_note" name="note" rows="3" placeholder="Masukkan alasan penolakan..." required></textarea>
                    </div>
                    <div class="alert alert-warning">
                        <i data-feather="alert-triangle"></i>
                        Anda akan menolak pengajuan cuti ini sebagai Keuangan. Tindakan ini tidak dapat dibatalkan.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">
                        <i data-feather="x"></i> Tolak
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
