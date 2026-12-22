@extends('layout.master')

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/select2/select2.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/bootstrap-datepicker/bootstrap-datepicker.min.css') }}" rel="stylesheet" />
@endpush

@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('biayaSppd') }}">Data Bantuan Mutasi</a></li>
            <li class="breadcrumb-item active" aria-current="page">Tambah</li>
        </ol>
    </nav>

    @include('components.alert')

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Tambah Data</h6>
                    <form class="forms-sample" action="{{ route('bantuanMutasi.store') }}" method="POST">
                        @csrf

                        <!-- Informasi Dasar -->
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <h6 class="text-primary mb-3">Informasi Dasar</h6>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Jarak Awal<span class="text-danger">*</span></label>
                                    <input type="number" name="jarak_awal" class="form-control" required
                                        value="{{ $bantuanMutasi->jarak_awal }}" />
                                    @error('jarak_awal')
                                        <label for="jarak_awal" class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Jarak Akhir<span class="text-danger">*</span></label>
                                    <input type="number" name="jarak_akhir" class="form-control" required
                                        value="{{ $bantuanMutasi->jarak_akhir }}" />
                                    @error('jarak_akhir')
                                        <label for="jarak_akhir"
                                            class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="inputStatusKawin" class="form-label fw-bold">
                                        Pilih Status Kawin<span class="text-danger">*</span>
                                    </label>
                                    <div class="position-relative">
                                        {{-- Input yang terlihat oleh pengguna --}}
                                        <input type="text" class="form-control" id="inputStatusKawin"
                                            name="nama_status_kawin" placeholder="Ketik untuk mencari Status Kawin"
                                            autocomplete="off" value="{{ $bantuanMutasi->statusKawin->name }}">

                                        {{-- Input tersembunyi untuk menyimpan ID --}}
                                        <input type="hidden" name="status_kawin_id" id="statusKawinId"
                                            value="{{ $bantuanMutasi->status_kawin_id }}">

                                        {{-- Daftar dropdown untuk hasil pencarian --}}
                                        <ul id="statusKawinList" class="list-group position-absolute w-100 d-none shadow-lg"
                                            style="z-index: 10;">
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tarif" class="form-label">Tarif<span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('tarif') is-invalid @enderror"
                                        id="tarif" name="tarif" value="{{ $bantuanMutasi->tarif }}"
                                        placeholder="Tarif">
                                    @error('tarif')
                                        <label for="tarif" class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="level_1" class="form-label">Level 1<span
                                            class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('level_1') is-invalid @enderror"
                                        id="level_1" name="level_1" value="{{ $bantuanMutasi->level_1 }}"
                                        placeholder="Level 1">
                                    @error('level_1')
                                        <label for="level_1" class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="level_2" class="form-label">Level 2<span
                                            class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('level_2') is-invalid @enderror"
                                        id="level_2" name="level_2" value="{{ $bantuanMutasi->level_2 }}"
                                        placeholder="Level 2">
                                    @error('level_2')
                                        <label for="level_2"
                                            class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="level_3" class="form-label">Level 3<span
                                            class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('level_3') is-invalid @enderror"
                                        id="level_3" name="level_3" value="{{ $bantuanMutasi->level_3 }}"
                                        placeholder="Level 3">
                                    @error('level_3')
                                        <label for="level_3"
                                            class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="level_4" class="form-label">Level 4<span
                                            class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('level_4') is-invalid @enderror"
                                        id="level_4" name="level_4" value="{{ $bantuanMutasi->level_4 }}"
                                        placeholder="Level 4">
                                    @error('level_4')
                                        <label for="level_4"
                                            class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="level_5" class="form-label">Level 5<span
                                            class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('level_5') is-invalid @enderror"
                                        id="level_5" name="level_5" value="{{ $bantuanMutasi->level_5 }}"
                                        placeholder="Level 5">
                                    @error('level_5')
                                        <label for="level_5"
                                            class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="level_6" class="form-label">Level 6<span
                                            class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('level_6') is-invalid @enderror"
                                        id="level_6" name="level_6" value="{{ $bantuanMutasi->level_6 }}"
                                        placeholder="Level 6">
                                    @error('level_6')
                                        <label for="level_6"
                                            class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="level_7" class="form-label">Level 7<span
                                            class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('level_7') is-invalid @enderror"
                                        id="level_7" name="level_7" value="{{ $bantuanMutasi->level_7 }}"
                                        placeholder="Level 7">
                                    @error('level_7')
                                        <label for="level_7"
                                            class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary me-2">
                                    <i data-feather="save" class="me-1"></i>
                                    Simpan
                                </button>
                                <a href="{{ route('biayaSppd') }}" class="btn btn-secondary">
                                    <i data-feather="x" class="me-1"></i>
                                    Batal
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('plugin-scripts')
    <script src="{{ asset('assets/plugins/select2/select2.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
@endpush


@push('custom-scripts')
    <script>
        // 1. Data Status Kawin dari Controller Laravel
        const dataStatusKawin = [
            @foreach ($statusKawin as $level)
                {
                    id: "{{ $level->id }}",
                    nama: "{{ $level->name }}"
                },
            @endforeach
        ];

        // 2. Mengambil elemen HTML
        const inputStatusKawin = document.getElementById('inputStatusKawin');
        const statusKawinId = document.getElementById('statusKawinId'); // Hidden input untuk ID
        const statusKawinList = document.getElementById('statusKawinList'); // Dropdown list

        /**
         * Fungsi untuk menampilkan daftar hasil pencarian.
         * @param {array} filteredItems - Array data yang sudah difilter.
         */
        function renderStatusKawinList(filteredItems) {
            statusKawinList.innerHTML = ''; // Kosongkan daftar sebelumnya

            if (filteredItems.length === 0) {
                statusKawinList.classList.add('d-none'); // Sembunyikan jika tidak ada hasil
                return;
            }

            filteredItems.forEach(item => {
                const li = document.createElement('a');
                li.href = '#';
                li.textContent = item.nama; // Hanya tampilkan nama
                li.classList.add('list-group-item', 'list-group-item-action');

                // Simpan data ID dan Nama di elemen menggunakan dataset
                li.dataset.id = item.id;
                li.dataset.nama = item.nama;

                // Tambahkan event saat item di-klik
                li.addEventListener('click', (e) => {
                    e.preventDefault();
                    // Set nilai input teks dan input ID tersembunyi
                    inputStatusKawin.value = e.target.dataset.nama;
                    statusKawinId.value = e.target.dataset.id;
                    statusKawinList.classList.add('d-none'); // Sembunyikan daftar
                });
                statusKawinList.appendChild(li);
            });

            statusKawinList.classList.remove('d-none'); // Tampilkan daftar
        }

        // 3. Event Listeners untuk interaksi pengguna

        // Tampilkan semua data saat input di-fokus (diklik)
        inputStatusKawin.addEventListener('focus', () => {
            renderStatusKawinList(dataStatusKawin);
        });

        // Lakukan filter saat pengguna mengetik
        inputStatusKawin.addEventListener('input', (e) => {
            statusKawinId.value = ''; // Reset ID saat mengetik untuk menghindari data salah
            const searchTerm = e.target.value.toLowerCase();

            const filtered = dataStatusKawin.filter(item =>
                item.nama.toLowerCase().includes(searchTerm)
            );

            renderStatusKawinList(filtered);
        });

        // Sembunyikan daftar saat fokus keluar dari input
        inputStatusKawin.addEventListener('blur', () => {
            // Beri jeda agar event 'click' pada item sempat berjalan
            setTimeout(() => {
                statusKawinList.classList.add('d-none');
            }, 200);
        });
    </script>
@endpush
