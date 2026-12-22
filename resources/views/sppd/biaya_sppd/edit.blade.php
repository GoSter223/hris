@extends('layout.master')

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/select2/select2.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/bootstrap-datepicker/bootstrap-datepicker.min.css') }}" rel="stylesheet" />
@endpush

@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('biayaSppd') }}">Data Biaya SPPD</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit</li>
        </ol>
    </nav>

    @include('components.alert')

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Edit Data</h6>
                    <form class="forms-sample" action="{{ route('biayaSppd.update', $biayaSppd->id) }}" method="POST">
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
                                    <label class="form-label">Periode Awal<span class="text-danger">*</span></label>
                                    <input type="date" name="periode_awal" class="form-control" required
                                        value="{{ $biayaSppd->periode_awal }}" />
                                    @error('periode_awal')
                                        <label for="periode_awal"
                                            class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Periode Akhir<span class="text-danger">*</span></label>
                                    <input type="date" name="periode_akhir" class="form-control" required
                                        value="{{ $biayaSppd->periode_akhir }}" />
                                    @error('periode_akhir')
                                        <label for="periode_akhir"
                                            class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="inputLevelSppd" class="form-label fw-bold">
                                        Pilih Level SPPD<span class="text-danger">*</span>
                                    </label>
                                    <div class="position-relative">
                                        {{-- Input yang terlihat oleh pengguna --}}
                                        <input type="text" class="form-control" id="inputLevelSppd"
                                            name="nama_level_sppd" placeholder="Ketik untuk mencari Level SPPD"
                                            autocomplete="off" value="{{ $biayaSppd->levelSppd->name ?? '' }}" required>

                                        {{-- Input tersembunyi untuk menyimpan ID --}}
                                        <input type="hidden" name="level_sppd_id" id="levelSppdId"
                                            value="{{ $biayaSppd->level_sppd_id }}">

                                        {{-- Daftar dropdown untuk hasil pencarian --}}
                                        <ul id="levelSppdList" class="list-group position-absolute w-100 d-none shadow-lg"
                                            style="z-index: 10;">
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="konsumsi" class="form-label">Konsumsi<span
                                            class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('konsumsi') is-invalid @enderror"
                                        id="konsumsi" name="konsumsi" value="{{ $biayaSppd->konsumsi }}"
                                        placeholder="Konsumsi">
                                    @error('konsumsi')
                                        <label for="konsumsi" class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="loundry" class="form-label">Loundry<span
                                            class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('loundry') is-invalid @enderror"
                                        id="loundry" name="loundry" value="{{ $biayaSppd->loundry }}"
                                        placeholder="Loundry">
                                    @error('loundry')
                                        <label for="loundry" class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="transportasi_lokal" class="form-label">Transportasi Lokal<span
                                            class="text-danger">*</span></label>
                                    <input type="number"
                                        class="form-control @error('transportasi_lokal') is-invalid @enderror"
                                        id="transportasi_lokal" name="transportasi_lokal"
                                        value="{{ $biayaSppd->transportasi_lokal }}" placeholder="Transportasi Lokal">
                                    @error('transportasi_lokal')
                                        <label for="transportasi_lokal"
                                            class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="penginapan" class="form-label">Penginapan<span
                                            class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('penginapan') is-invalid @enderror"
                                        id="penginapan" name="penginapan" value="{{ $biayaSppd->penginapan }}"
                                        placeholder="Penginapan">
                                    @error('penginapan')
                                        <label for="penginapan"
                                            class="error mt-1 tx-13 text-danger">{{ $message }}</label>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="lumpsum_penginapan" class="form-label">Lumpsum Penginapan<span
                                            class="text-danger">*</span></label>
                                    <input type="number"
                                        class="form-control @error('lumpsum_penginapan') is-invalid @enderror"
                                        id="lumpsum_penginapan" name="lumpsum_penginapan"
                                        value="{{ $biayaSppd->lumpsum_penginapan }}" placeholder="Lumpsum Penginapan">
                                    @error('lumpsum_penginapan')
                                        <label for="lumpsum_penginapan"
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
        // 1. Data Level SPPD dari Controller Laravel
        const dataLevelSppd = [
            @foreach ($levelSppd as $level)
                {
                    id: "{{ $level->id }}",
                    nama: "{{ $level->name }}"
                },
            @endforeach
        ];

        // 2. Mengambil elemen HTML
        const inputLevelSppd = document.getElementById('inputLevelSppd');
        const levelSppdId = document.getElementById('levelSppdId'); // Hidden input untuk ID
        const levelSppdList = document.getElementById('levelSppdList'); // Dropdown list

        /**
         * Fungsi untuk menampilkan daftar hasil pencarian.
         * @param {array} filteredItems - Array data yang sudah difilter.
         */
        function renderLevelSppdList(filteredItems) {
            levelSppdList.innerHTML = ''; // Kosongkan daftar sebelumnya

            if (filteredItems.length === 0) {
                levelSppdList.classList.add('d-none'); // Sembunyikan jika tidak ada hasil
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
                    inputLevelSppd.value = e.target.dataset.nama;
                    levelSppdId.value = e.target.dataset.id;
                    levelSppdList.classList.add('d-none'); // Sembunyikan daftar
                });
                levelSppdList.appendChild(li);
            });

            levelSppdList.classList.remove('d-none'); // Tampilkan daftar
        }

        // 3. Event Listeners untuk interaksi pengguna

        // Tampilkan semua data saat input di-fokus (diklik)
        inputLevelSppd.addEventListener('focus', () => {
            renderLevelSppdList(dataLevelSppd);
        });

        // Lakukan filter saat pengguna mengetik
        inputLevelSppd.addEventListener('input', (e) => {
            levelSppdId.value = ''; // Reset ID saat mengetik untuk menghindari data salah
            const searchTerm = e.target.value.toLowerCase();

            const filtered = dataLevelSppd.filter(item =>
                item.nama.toLowerCase().includes(searchTerm)
            );

            renderLevelSppdList(filtered);
        });

        // Sembunyikan daftar saat fokus keluar dari input
        inputLevelSppd.addEventListener('blur', () => {
            // Beri jeda agar event 'click' pada item sempat berjalan
            setTimeout(() => {
                levelSppdList.classList.add('d-none');
            }, 200);
        });
    </script>
@endpush
