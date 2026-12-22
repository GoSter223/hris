<form action="{{ route('suplisi.store') }}" method="POST">
    @csrf
    <div class="form-group">
        <label for="nip">NIP <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="nip" name="nip" required>
    </div>
    <div class="form-group">
        <label for="nama_pegawai">Nama Pegawai <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="nama_pegawai" name="nama_pegawai" required>
    </div>
    <div class="form-group">
        <label for="bulan">Bulan (MM-YYYY) <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="bulan" name="bulan" placeholder="e.g., 01-2023" pattern="(0[1-9]|1[0-2])-\d{4}" required>
        <small class="form-text text-muted">Format: MM-YYYY (contoh: 01-2023)</small>
    </div>
    <div class="form-group">
        <label for="gaji">Gaji</label>
        <input type="number" step="0.01" class="form-control" id="gaji" name="gaji">
    </div>
    <div class="form-group">
        <label for="p2_1a">P2-1A</label>
        <input type="number" step="0.01" class="form-control" id="p2_1a" name="p2_1a">
    </div>
    <div class="form-group">
        <label for="p2_1b">P2-1B</label>
        <input type="number" step="0.01" class="form-control" id="p2_1b" name="p2_1b">
    </div>
    <div class="form-group">
        <label for="tunjangan_lokasi">Tunjangan Lokasi</label>
        <input type="number" step="0.01" class="form-control" id="tunjangan_lokasi" name="tunjangan_lokasi">
    </div>
    <div class="form-group">
        <label for="tunjangan_perumahan">Tunjangan Perumahan</label>
        <input type="number" step="0.01" class="form-control" id="tunjangan_perumahan" name="tunjangan_perumahan">
    </div>
    <div class="form-group">
        <label for="tunjangan_transportasi">Tunjangan Transportasi</label>
        <input type="number" step="0.01" class="form-control" id="tunjangan_transportasi" name="tunjangan_transportasi">
    </div>
    <div class="form-group">
        <label for="bantuan_pulsa">Bantuan Pulsa</label>
        <input type="number" step="0.01" class="form-control" id="bantuan_pulsa" name="bantuan_pulsa">
    </div>
    <div class="form-group">
        <label for="cuti">Cuti</label>
        <input type="number" step="0.01" class="form-control" id="cuti" name="cuti">
    </div>
    <div class="form-group">
        <label for="thr">THR</label>
        <input type="number" step="0.01" class="form-control" id="thr" name="thr">
    </div>
    <div class="form-group">
        <label for="iks">IKS</label>
        <input type="number" step="0.01" class="form-control" id="iks" name="iks">
    </div>
    <div class="form-group">
        <label for="ikp">IKP</label>
        <input type="number" step="0.01" class="form-control" id="ikp" name="ikp">
    </div>
    <div class="form-group">
        <label for="winduan">Winduan</label>
        <input type="number" step="0.01" class="form-control" id="winduan" name="winduan">
    </div>
    <div class="form-group">
        <label for="honorarium_eo">Honorarium EO</label>
        <input type="number" step="0.01" class="form-control" id="honorarium_eo" name="honorarium_eo">
    </div>
    <div class="form-group">
        <label for="total">Total</label>
        <input type="number" step="0.01" class="form-control" id="total" name="total">
    </div>
    <div class="modal-footer d-flex justify-content-between">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </div>
</form>
