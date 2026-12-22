@extends('layout.master')

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/select2/select2.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/bootstrap-datepicker/bootstrap-datepicker.min.css') }}" rel="stylesheet" />
@endpush

@section('content')
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('listPajak') }}">List Pajak</a></li>
            <li class="breadcrumb-item active" aria-current="page">Tambah</li>
        </ol>
    </nav>

    @include('components.alert')

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Tambah List Pajak</h6>
                    <form class="forms-sample" action="{{ route('listPajak.store') }}" method="POST">
                        @csrf

                        <!-- Informasi Dasar -->
                        <div class="row">
                            <div class="col-md-12">
                                <h6 class="text-primary mb-3">Input Data</h6>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="inputNamaKpp" class="form-label fw-bold">
                                        Masukkan NIP/Nama<span class="text-danger">*</span>
                                    </label>
                                    <div class="position-relative">
                                        <input type="text" class="form-control" id="inputNamaKpp" name="nama_kpp"
                                            placeholder="NIP/Nama" autocomplete="off">
                                        <input type="hidden" name="pegawai_id" id="pegawaiId">
                                        <ul id="namaList" class="list-group position-absolute w-100 d-none shadow-lg"
                                            style="z-index: 10;">
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary me-2">
                                    <i data-feather="save" class="me-1"></i>
                                    Simpan
                                </button>
                                <a href="{{ route('pengaturanKpp') }}" class="btn btn-secondary">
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
        // Data pegawai dalam format array of objects
        const data = [
            @foreach ($pegawai as $p)
                {
                    id: "{{ $p->id }}",
                    nip: "{{ $p->nip }}",
                    nama: "{{ $p->nama_pegawai }}"
                },
            @endforeach
        ];

        const inputNamaKpp = document.getElementById('inputNamaKpp');
        const pegawaiId = document.getElementById('pegawaiId'); // Ambil hidden input
        const namaList = document.getElementById('namaList');

        function renderNamaList(filteredItems) {
            namaList.innerHTML = '';
            if (filteredItems.length === 0) {
                namaList.classList.add('d-none');
                return;
            }

            filteredItems.forEach(item => {
                const li = document.createElement('a');
                li.href = '#';
                li.textContent = `${item.nip} | ${item.nama}`; // Tampilkan NIP dan Nama
                li.classList.add('list-group-item', 'list-group-item-action');

                // Simpan data ID di elemen li
                li.dataset.id = item.id;
                li.dataset.nama = `${item.nip} | ${item.nama}`;

                li.addEventListener('click', (e) => {
                    e.preventDefault();
                    // Set nilai input dan hidden input
                    inputNamaKpp.value = e.target.dataset.nama;
                    pegawaiId.value = e.target.dataset.id;
                    namaList.classList.add('d-none');
                });
                namaList.appendChild(li);
            });
            namaList.classList.remove('d-none');
        }

        inputNamaKpp.addEventListener('focus', () => {
            renderNamaList(data);
        });

        inputNamaKpp.addEventListener('input', (e) => {
            pegawaiId.value = ''; // Reset ID saat mengetik
            const searchTerm = e.target.value.toLowerCase();
            const filtered = data.filter(item =>
                item.nama.toLowerCase().includes(searchTerm) || item.nip.toLowerCase().includes(searchTerm)
            );
            renderNamaList(filtered);
        });

        inputNamaKpp.addEventListener('blur', () => {
            setTimeout(() => {
                namaList.classList.add('d-none');
            }, 200);
        });
    </script>
@endpush
