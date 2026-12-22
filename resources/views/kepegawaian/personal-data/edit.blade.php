@extends('layout.master')

@section('content')
<nav class="page-breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('personal-data.index') }}">Personal Data</a></li>
        <li class="breadcrumb-item active" aria-current="page">Ubah</li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title">Ubah Data Pegawai</h6>
                @include('components.alert')
                <form action="{{ route('personal-data.update', $p->id) }}" method="POST" class="forms-sample">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">nip<span class="text-danger">*</span></label>
                                <input type="text" name="nip" class="form-control" value="{{ old('nip', $p->nip) }}" required />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tanggal Masuk<span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_masuk" class="form-control" value="{{ old('tanggal_masuk', optional($p->tgl_masuk)->format('Y-m-d')) }}" required />
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Start Date<span class="text-danger">*</span></label>
                                <input type="date" name="start_date" class="form-control" value="{{ old('start_date', optional($p->start_date)->format('Y-m-d')) }}" required />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">End Date<span class="text-danger">*</span></label>
                                <input type="date" name="end_date" class="form-control" value="{{ old('end_date', optional($p->end_date)->format('Y-m-d')) }}" required />
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tanggal Capeg</label>
                                <input type="date" name="tanggal_capeg" class="form-control" value="{{ old('tanggal_capeg', optional($p->tgl_capeg)->format('Y-m-d')) }}" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tanggal Pegawai Tetap</label>
                                <input type="date" name="tanggal_tetap" class="form-control" value="{{ old('tanggal_tetap', optional($p->tgl_tetap)->format('Y-m-d')) }}" />
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Keterangan Mutasi<span class="text-danger">*</span></label>
                                <select name="keterangan_mutasi_id" class="form-select" required>
                                    <option value="" disabled>-- Pilih --</option>
                                    @foreach($keteranganMutasis as $m)
                                        <option value="{{ $m->id }}" {{ old('keterangan_mutasi_id', $p->keterangan_mutasi_id ?? '') == $m->id ? 'selected' : '' }}>{{ $m->kode }} - {{ $m->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Person Grade<span class="text-danger">*</span></label>
                                <select name="grade_id" class="form-select" required>
                                    <option value="" disabled>-- Pilih --</option>
                                    @foreach($grades as $g)
                                        <option value="{{ $g->id }}" {{ old('grade_id', $p->grade_id) == $g->id ? 'selected' : '' }}>{{ $g->kode }} - {{ $g->label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Title<span class="text-danger">*</span></label>
                                <select name="title_id" class="form-select" required>
                                    <option value="" disabled>-- Pilih --</option>
                                    @foreach($titles as $t)
                                        <option value="{{ $t->id }}" {{ old('title_id', $p->title_id) == $t->id ? 'selected' : '' }}>{{ $t->kode }} - {{ $t->label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap<span class="text-danger">*</span></label>
                                <input type="text" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap', $p->nama) }}" required />
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Gelar Depan</label>
                                <select name="gelar_depan_id" class="form-select">
                                    <option value="">-- Pilih --</option>
                                    @foreach($gelarDepans as $gd)
                                        <option value="{{ $gd->id }}" {{ old('gelar_depan_id', $p->gelar_depan_id) == $gd->id ? 'selected' : '' }}>{{ $gd->kode }} - {{ $gd->label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Gelar Belakang</label>
                                <select name="gelar_belakang_id" class="form-select">
                                    <option value="">-- Pilih --</option>
                                    @foreach($gelarBelakangs as $gb)
                                        <option value="{{ $gb->id }}" {{ old('gelar_belakang_id', $p->gelar_belakang_id) == $gb->id ? 'selected' : '' }}>{{ $gb->kode }} - {{ $gb->label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Know As</label>
                                <input type="text" name="know_as" class="form-control" value="{{ old('know_as', $p->know_as) }}" />
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tempat Lahir<span class="text-danger">*</span></label>
                                <input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir', $p->tempat_lahir) }}" required />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tanggal Lahir<span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', optional($p->tgl_lahir)->format('Y-m-d')) }}" required />
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Negara Kelahiran<span class="text-danger">*</span></label>
                                <select name="negara_kelahiran_id" class="form-select" required>
                                    <option value="" disabled>-- Pilih --</option>
                                    @foreach($negaras as $n)
                                        <option value="{{ $n->id }}" {{ old('negara_kelahiran_id', $p->kode_negara) == $n->id ? 'selected' : '' }}>{{ $n->kode }} - {{ $n->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Jenis Kelamin<span class="text-danger">*</span></label>
                                <select name="jenis_kelamin_id" class="form-select" required>
                                    <option value="" disabled>-- Pilih --</option>
                                    @foreach($jenisKelamins as $jk)
                                        <option value="{{ $jk->id }}" {{ old('jenis_kelamin_id', $p->jenis_kelamin) == $jk->id ? 'selected' : '' }}>{{ $jk->kode }} - {{ $jk->label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Agama<span class="text-danger">*</span></label>
                                <select name="agama_id" class="form-select" required>
                                    <option value="" disabled>-- Pilih --</option>
                                    @foreach($agamas as $a)
                                        <option value="{{ $a->id }}" {{ old('agama_id', $p->id_agama) == $a->id ? 'selected' : '' }}>{{ $a->kode }} - {{ $a->label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Status Nikah<span class="text-danger">*</span></label>
                                <select name="status_nikah_id" class="form-select" required>
                                    <option value="" disabled>-- Pilih --</option>
                                    @foreach($statusNikahs as $sn)
                                        <option value="{{ $sn->id }}" {{ old('status_nikah_id', $p->status_nikah) == $sn->id ? 'selected' : '' }}>{{ $sn->kode }} - {{ $sn->label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tanggal Nikah</label>
                                <input type="date" name="tanggal_nikah" class="form-control" value="{{ old('tanggal_nikah', optional($p->tgl_nikah)->format('Y-m-d')) }}" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Warganegara<span class="text-danger">*</span></label>
                                <select name="kewarganegaraan_id" class="form-select" required>
                                    <option value="" disabled>-- Pilih --</option>
                                    @foreach($kewarganegaraans as $kw)
                                        <option value="{{ $kw->id }}" {{ old('kewarganegaraan_id', $p->status_warganegara) == $kw->id ? 'selected' : '' }}>{{ $kw->kode }} - {{ $kw->label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Gol Darah<span class="text-danger">*</span></label>
                                <select name="gol_darah_id" class="form-select" required>
                                    <option value="" disabled>-- Pilih --</option>
                                    @foreach($golDarahs as $gd)
                                        <option value="{{ $gd->id }}" {{ old('gol_darah_id', $p->gol_darah) == $gd->id ? 'selected' : '' }}>{{ $gd->kode }} - {{ $gd->label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Suku<span class="text-danger">*</span></label>
                                <select name="suku_id" class="form-select" required>
                                    <option value="" disabled>-- Pilih --</option>
                                    @foreach($sukus as $s)
                                        <option value="{{ $s->id }}" {{ old('suku_id', $p->suku) == $s->id ? 'selected' : '' }}>{{ $s->label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <h6 class="mt-2">Nomor Telepon</h6>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Utama</label>
                                <input type="text" name="phone_utama" class="form-control" value="{{ old('phone_utama', $p->telepon_utama) }}" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Cadangan 1</label>
                                <input type="text" name="phone_cadangan_1" class="form-control" value="{{ old('phone_cadangan_1', $p->telepon_cadangan1) }}" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Cadangan 2</label>
                                <input type="text" name="phone_cadangan_2" class="form-control" value="{{ old('phone_cadangan_2', $p->telepon_cadangan2) }}" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Cadangan 3</label>
                                <input type="text" name="phone_cadangan_3" class="form-control" value="{{ old('phone_cadangan_3', $p->telepon_cadangan3) }}" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Darurat</label>
                                <input type="text" name="phone_darurat" class="form-control" value="{{ old('phone_darurat', $p->telepon_darurat) }}" />
                            </div>
                        </div>

                        <div class="col-md-12">
                            <h6 class="mt-2">NIK & NPWP</h6>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">NIK (Nomor KTP)<span class="text-danger">*</span></label>
                                <input type="text" name="nik" class="form-control" value="{{ old('nik', $p->nik) }}" required />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">NPWP<span class="text-danger">*</span></label>
                                <input type="text" name="npwp" class="form-control" value="{{ old('npwp', $p->npwp) }}" required />
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Jenis DPLK</label>
                                <select name="jenis_dplk_id" class="form-select">
                                    <option value="">-- Pilih --</option>
                                    @foreach($jenisDplks as $jd)
                                        <option value="{{ $jd->id }}" {{ old('jenis_dplk_id', $p->jenis_dplk_id) == $jd->id ? 'selected' : '' }}>{{ $jd->kode }} - {{ $jd->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6"></div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">ID DPLK</label>
                                <input type="text" name="id_dplk" class="form-control" value="{{ old('id_dplk', $p->id_dplk) }}" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Bank DPLK</label>
                                <input type="text" name="bank_dplk" class="form-control" value="{{ old('bank_dplk', $p->bank_dplk) }}" />
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">No BPJS Kesehatan</label>
                                <input type="text" name="no_bpjs_kesehatan" class="form-control" value="{{ old('no_bpjs_kesehatan', $p->no_bpjs_kes) }}" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">No BPJS Ketenagakerjaan</label>
                                <input type="text" name="no_bpjs_ketenagakerjaan" class="form-control" value="{{ old('no_bpjs_ketenagakerjaan', $p->no_bpjs_tk) }}" />
                            </div>
                        </div>

                        <div class="col-md-12">
                            <h6 class="mt-2">Data Bank Payroll</h6>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Bank Payroll<span class="text-danger">*</span></label>
                                <input type="text" name="bank_payroll" class="form-control" value="{{ old('bank_payroll', $p->bank_payroll) }}" required />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">No Rekening<span class="text-danger">*</span></label>
                                <input type="text" name="no_rekening" class="form-control" value="{{ old('no_rekening', $p->no_rek_payroll) }}" required />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Atas Nama<span class="text-danger">*</span></label>
                                <input type="text" name="atas_nama" class="form-control" value="{{ old('atas_nama', $p->an_payroll) }}" required />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Status Integrasi<span class="text-danger">*</span></label>
                                <select name="status_integrasi" class="form-select" required>
                                    <option value="" disabled>-- Pilih --</option>
                                    <option value="integrated" {{ old('status_integrasi', $p->status_integrasi) == 'integrated' ? 'selected' : '' }}>Terintegrasi</option>
                                    <option value="non-integrated" {{ old('status_integrasi', $p->status_integrasi) == 'non-integrated' ? 'selected' : '' }}>Tidak Terintegrasi</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Remarks</label>
                                <textarea name="remarks" class="form-control" rows="3">{{ old('remarks', $p->remarks) }}</textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Alasan Non-aktif</label>
                                <textarea name="alasan_nonaktif" class="form-control" rows="3">{{ old('alasan_nonaktif', $p->alasan_nonaktif) }}</textarea>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Alamat</label>
                                <textarea name="alamat" class="form-control" rows="3">{{ old('alamat', $p->alamat) }}</textarea>
                            </div>
                        </div>

                        <div class="col-md-12 mt-2">
                            <button type="submit" class="btn btn-primary me-2">Simpan</button>
                            <a href="{{ route('personal-data.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection


