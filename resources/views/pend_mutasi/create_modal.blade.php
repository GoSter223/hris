<form action="{{ route('pend-mutasi.store') }}" method="POST">
    @csrf
    <div class="form-group">
        <label for="nip">NIP <span class="text-danger">*</span></label>
        <input type="text" name="nip" id="nip" class="form-control" value="{{ old('nip') }}" required>
    </div>
    <div class="form-group">
        <label for="nama_pegawai">Nama Pegawai <span class="text-danger">*</span></label>
        <input type="text" name="nama_pegawai" id="nama_pegawai" class="form-control" value="{{ old('nama_pegawai') }}" required>
    </div>
    <div class="form-group">
        <label for="tahun">Tahun <span class="text-danger">*</span></label>
        <input type="text" name="tahun" id="tahun" class="form-control" value="{{ old('tahun', date('Y')) }}" required>
    </div>
    <div class="form-group">
        <label for="bulan_awal">Bulan Awal (MM-YYYY) <span class="text-danger">*</span></label>
        <input type="text" name="bulan_awal" id="bulan_awal" class="form-control" placeholder="e.g., 01-2023" value="{{ old('bulan_awal') }}" required>
    </div>
    <div class="form-group">
        <label for="bulan_akhir">Bulan Akhir (MM-YYYY) <span class="text-danger">*</span></label>
        <input type="text" name="bulan_akhir" id="bulan_akhir" class="form-control" placeholder="e.g., 12-2023" value="{{ old('bulan_akhir') }}" required>
    </div>
    <div class="form-group">
        <label for="pendapatan_netto">Pendapatan Netto</label>
        <input type="number" step="0.01" name="pendapatan_netto" id="pendapatan_netto" class="form-control" value="{{ old('pendapatan_netto', 0) }}">
    </div>
    <div class="form-group">
        <label for="pph_terpotong">PPh Terpotong</label>
        <input type="number" step="0.01" name="pph_terpotong" id="pph_terpotong" class="form-control" value="{{ old('pph_terpotong', 0) }}">
    </div>
    <div class="modal-footer">
        <a href="{{ route('pend-mutasi.index') }}"><button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button></a>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </div>
</form>
