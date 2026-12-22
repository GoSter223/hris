@extends('layout.master')

@push('plugin-styles')
<link href="{{ asset('assets/plugins/select2/select2.min.css') }}" rel="stylesheet" />
@endpush

@section('content')
<nav class="page-breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('pemberhentian.index') }}">Pemberhentian</a></li>
        <li class="breadcrumb-item active" aria-current="page">Tambah</li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title">Tambah Pemberhentian</h6>
                @include('components.alert')
                <form action="{{ route('pemberhentian.store') }}" method="POST" class="forms-sample">
                    @csrf
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label">Pilih NIP / Nama<span class="text-danger">*</span></label>
                                <select id="pegawai_select" name="pegawai_id" class="form-select" required></select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Tanggal Berhenti<span class="text-danger">*</span></label>
                                <input type="date" name="tgl_berhenti" class="form-control" required />
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Person Grade</label>
                                <input type="text" id="person_grade" class="form-control" readonly />
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">PHDP Terakhir</label>
                                <input type="text" name="phdp_terakhir" class="form-control" />
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">NIK</label>
                                <input type="text" id="nik" class="form-control" readonly />
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">DPLK/Dapen</label>
                                <select name="jenis_dplk_id" id="jenis_dplk_id" class="form-select">
                                    <option value="">-- Pilih --</option>
                                    @foreach($jenisDplk as $jd)
                                        <option value="{{ $jd->id }}">{{ $jd->kode }} - {{ $jd->jenis_dplk }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">No Peserta</label>
                                <input type="text" name="no_peserta" id="no_peserta" class="form-control" />
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Tgl Lahir</label>
                                <input type="date" id="tgl_lahir" class="form-control" readonly />
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Tgl Masuk</label>
                                <input type="date" id="tgl_masuk" class="form-control" readonly />
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Tgl Capeg</label>
                                <input type="date" id="tgl_capeg" class="form-control" readonly />
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Tgl Tetap</label>
                                <input type="date" id="tgl_tetap" class="form-control" readonly />
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Tahun Pemberhentian</label>
                                <select name="tahun_pemberhentian" id="tahun_pemberhentian" class="form-select">
                                    <option value="">-- Pilih Tahun --</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Alasan Berhenti<span class="text-danger">*</span></label>
                                <select name="alasan_berhenti_id" class="form-select" required>
                                    <option value="" disabled selected>-- Pilih --</option>
                                    @foreach($alasan as $a)
                                        <option value="{{ $a->id }}">{{ $a->kode }} - {{ $a->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-12 mt-2">
                            <button type="submit" class="btn btn-primary me-2">Simpan</button>
                            <a href="{{ route('pemberhentian.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('plugin-scripts')
<script src="{{ asset('assets/plugins/select2/select2.min.js') }}"> </script>
@endpush

@push('custom-scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  const $sel = $('#pegawai_select');
  $sel.select2({
    theme: 'bootstrap4',
    placeholder: 'Cari NIP / Nama...',
    ajax: {
      url: '{{ route('pemberhentian.search') }}',
      dataType: 'json',
      delay: 250,
      data: params => ({ q: params.term }),
      processResults: data => data
    }
  });

  $sel.on('select2:select', function (e) {
    const id = e.params.data.id;
    fetch(`{{ url('pemberhentian/pegawai') }}/${id}`)
      .then(r => r.json())
      .then(d => {
        $('#person_grade').val(d.person_grade || '');
        $('#nik').val(d.nik || '');
        $('#jenis_dplk_id').val(d.jenis_dplk_id || '').trigger('change');
        $('#no_peserta').val(d.no_peserta || '');
        $('#tgl_lahir').val(d.tgl_lahir || '');
        $('#tgl_masuk').val(d.tgl_masuk || '');
        $('#tgl_capeg').val(d.tgl_capeg || '');
        $('#tgl_tetap').val(d.tgl_tetap || '');
      });
  });

  // Autofill tahun pemberhentian dari tanggal berhenti
  const $tglBerhenti = document.querySelector('input[name="tgl_berhenti"]');
  const $tahun = document.getElementById('tahun_pemberhentian');
  function fillYearOptions(selectedYear) {
    $tahun.innerHTML = '<option value="">-- Pilih Tahun --</option>';
    const base = (new Date()).getFullYear();
    for (let y = base - 5; y <= base + 5; y++) {
      const opt = document.createElement('option');
      opt.value = y; opt.textContent = y;
      if (selectedYear && y == selectedYear) opt.selected = true;
      $tahun.appendChild(opt);
    }
  }
  // Initial fill using current value if already set
  fillYearOptions();
  if ($tglBerhenti && $tglBerhenti.value) {
    const y = new Date($tglBerhenti.value).getFullYear();
    if (!isNaN(y)) fillYearOptions(y);
  }
  $tglBerhenti.addEventListener('change', function(){
    if (this.value) {
      const year = new Date(this.value).getFullYear();
      fillYearOptions(year);
    }
  });
});
</script>
@endpush


