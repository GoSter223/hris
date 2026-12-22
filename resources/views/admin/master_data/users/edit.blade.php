@extends('layout.master')

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/@fortawesome/fontawesome-free/css/all.min.css') }}" rel="stylesheet" />
@endpush

@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.master_data.users.index') }}">User</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit Data</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Edit User: {{ $user->name }}</h4>
        </div>
    </div>

    @include('components.alert')

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.master_data.users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                @error('name') <div class="text-danger">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="nip" class="form-label">NIP</label>
                                <input type="text" class="form-control" id="nip" name="nip" value="{{ old('nip', $user->nip) }}">
                                @error('nip') <div class="text-danger">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" name="username" value="{{ old('username', $user->username) }}" required>
                                @error('username') <div class="text-danger">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                @error('email') <div class="text-danger">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label">Password Baru (kosongkan jika tidak ingin diubah)</label>
                                <input type="password" class="form-control" id="password" name="password">
                                @error('password') <div class="text-danger">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Nomor Telepon</label>
                                <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $user->phone) }}">
                                @error('phone') <div class="text-danger">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="address" class="form-label">Alamat</label>
                                <input type="text" class="form-control" id="address" name="address" value="{{ old('address', $user->address) }}">
                                @error('address') <div class="text-danger">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="role" class="form-label">Role</label>
                                <select class="form-select" id="role" name="role" required>
                                    <option value="">Pilih Role</option>
                                    <option value="administrator" {{ (old('role', $user->role) == 'administrator') ? 'selected' : '' }}>Admin</option>
                                    <option value="Keuangan" {{ (old('role', $user->role) == 'keuangan') ? 'selected' : '' }}>Keuangan</option>
                                    <option value="sdm" {{ (old('role', $user->role) == 'sdm') ? 'selected' : '' }}>SDM</option>
                                </select>
                                @error('role') <div class="text-danger">{{ $message }}</div> @enderror
                            </div>
                             <div class="col-md-6 mb-3">
                                <label for="photo" class="form-label">Upload Foto</label>
                                <input type="file" class="form-control" id="photo" name="photo">
                                <small class="text-muted">Format: JPG, PNG, GIF, SVG. Max: 2MB.</small>
                                @error('photo') <div class="text-danger">{{ $message }}</div> @enderror

                                @if ($user->photo)
                                    <div class="mt-2">
                                        <p>Foto Saat Ini:</p>
                                        <img src="{{ Storage::url($user->photo) }}" alt="Foto Profil" class="img-thumbnail" style="max-width: 150px;">
                                        <div class="form-check mt-2">
                                            <input class="form-check-input" type="checkbox" name="clear_photo" id="clear_photo" value="1">
                                            <label class="form-check-label" for="clear_photo">
                                                Hapus Foto Saat Ini
                                            </label>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="birthplace" class="form-label">Tempat Lahir</label>
                                <input type="text" class="form-control" id="birthplace" name="birthplace" value="{{ old('birthplace', $user->birthplace) }}">
                                @error('birthplace') <div class="text-danger">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="birthdate" class="form-label">Tanggal Lahir</label>
                                <input type="date" class="form-control" id="birthdate" name="birthdate" value="{{ old('birthdate', $user->birthdate ? $user->birthdate->format('Y-m-d') : '') }}">
                                @error('birthdate') <div class="text-danger">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="gender" class="form-label">Jenis Kelamin</label>
                                <select class="form-select" id="gender" name="gender">
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="Laki-laki" {{ (old('gender', $user->gender) == 'Laki-laki') ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="Perempuan" {{ (old('gender', $user->gender) == 'Perempuan') ? 'selected' : '' }}>Perempuan</option>
                                </select>
                                @error('gender') <div class="text-danger">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="position" class="form-label">Jabatan</label>
                                <input type="text" class="form-control" id="position" name="position" value="{{ old('position', $user->position) }}">
                                @error('position') <div class="text-danger">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="kd_unit_pelaksana" class="form-label">Unit Pelaksana</label>
                            <select class="form-select" id="kd_unit_pelaksana" name="kd_unit_pelaksana">
                                <option value="">Pilih Unit Pelaksana</option>
                                @foreach($unitPelaksanas as $unit)
                                    <option value="{{ $unit->id_unit_pelaksana }}" {{ (old('kd_unit_pelaksana', $user->kd_unit_pelaksana) == $unit->id_unit_pelaksana) ? 'selected' : '' }}>
                                        {{ $unit->nama_unit_pelaksana }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kd_unit_pelaksana') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <button type="submit" class="btn btn-primary me-2">Perbarui</button>
                        <a href="{{ route('admin.master_data.users.index') }}" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('custom-scripts')
    <script>
        // Inisialisasi Feather icons jika belum diinisialisasi di layout master
        if (typeof feather !== 'undefined') {
            feather.replace();
        }
    </script>
@endpush
