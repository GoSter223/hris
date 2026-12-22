@extends('layout.master')

@section('content')
<nav class="page-breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('ee-subgroup.index') }}">EE Subgroup</a></li>
        <li class="breadcrumb-item active" aria-current="page">Ubah</li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title">Ubah EE Subgroup</h6>
                @include('components.alert')
                <form action="{{ route('ee-subgroup.update', $eeSubgroup->id) }}" method="POST" class="forms-sample">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="kode_ee_subgroup" class="form-label">Kode Subgroup</label>
                        <input type="text" class="form-control" id="kode_ee_subgroup" name="kode_ee_subgroup" maxlength="300" value="{{ old('kode_ee_subgroup', $eeSubgroup->kode_ee_subgroup) }}" required />
                    </div>
                    <div class="mb-3">
                        <label for="ee_subgroup" class="form-label">EE Subgroup</label>
                        <input type="text" class="form-control" id="ee_subgroup" name="ee_subgroup" maxlength="200" value="{{ old('ee_subgroup', $eeSubgroup->ee_subgroup) }}" required />
                    </div>
                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <input type="text" class="form-control" id="keterangan" name="keterangan" maxlength="200" value="{{ old('keterangan', $eeSubgroup->keterangan) }}" />
                    </div>
                    <div class="mb-3">
                        <label for="kode_ee_group" class="form-label">Kode EE Group</label>
                        <select class="form-select" id="kode_ee_group" name="kode_ee_group" required>
                            <option value="" disabled>-- Pilih Kode EE Group --</option>
                            @foreach($eeGroups as $g)
                                <option value="{{ $g->kode_ee_group }}" data-ee-name="{{ $g->ee_group }}" {{ (old('kode_ee_group', $eeSubgroup->kode_ee_group) == $g->kode_ee_group) ? 'selected' : '' }}>
                                    {{ $g->kode_ee_group }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="ee_group" class="form-label">EE Group</label>
                        <input type="text" class="form-control" id="ee_group" name="ee_group" maxlength="200" value="{{ old('ee_group', $eeSubgroup->ee_group) }}" readonly />
                    </div>
                    <button type="submit" class="btn btn-primary me-2">Simpan</button>
                    <a href="{{ route('ee-subgroup.index') }}" class="btn btn-secondary">Batal</a>
                </form>
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        const select = document.getElementById('kode_ee_group');
                        const nameInput = document.getElementById('ee_group');
                        function syncName() {
                            const opt = select.options[select.selectedIndex];
                            nameInput.value = opt ? (opt.getAttribute('data-ee-name') || '') : '';
                        }
                        select.addEventListener('change', syncName);
                        syncName();
                    });
                </script>
            </div>
        </div>
    </div>
</div>
@endsection


