@extends('layout.master')

@section('content')
@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif
<div class="w-100 mt-2">
    <div class="row justify-content-start">
        {{-- CHART BERDASARKAN JENIS --}}
        <div class="col-md-6 mt-1 w-100 h-50">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-header bg-success text-white text-center">
                    <h4 class="mb-0">Sebaran Data Pegawai Berdasarkan Jenis</h4>
                </div>
                <div class="card-body">
                    <canvas id="pegawaiChartJenis" height="50"></canvas>
                </div>
            </div>
        </div>
        {{-- CHART BERDASARKAN JABATAN --}}
        <div class="col-md-6">
            <div class="card shadow-lg border-0 rounded-3 mt-3">
                <div class="card-header bg-primary text-white text-center">
                    <h4 class="mb-0">Sebaran Data Pegawai Berdasarkan Jabatan</h4>
                </div>
                <div class="card-body">
                    <canvas id="pegawaiChartJabatan" height="80"></canvas>
                </div>
            </div>
        </div>
        {{-- CHART BERDASARKAN UNIT --}}
        <div class="col-md-6">
            <div class="card shadow-lg border-0 rounded-3 mt-3">
                <div class="card-header bg-primary text-white text-center">
                    <h4 class="mb-0">Sebaran Data Pegawai Berdasarkan Unit</h4>
                </div>
                <div class="card-body">
                    <canvas id="pegawaiChartUnit" height="80"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Inisialisasi Chart untuk Jabatan
    const ctxJabatan = document.getElementById('pegawaiChartJabatan').getContext('2d');
    const pegawaiChartJabatan = new Chart(ctxJabatan, {
        type: 'doughnut',
        responsive: true,
        maintainAspectRatio: false,
        data: {
            labels: @json($labels),
            datasets: [{
                label: 'Jumlah Pegawai',
                data: @json($values),
                backgroundColor: [
                    '#4e73df',
                    '#1cc88a',
                    '#36b9cc',
                    '#f6c23e',
                    '#e74a3b',
                    '#858796',
                    '#20c997'
                ],
                borderColor: '#fff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        font: {
                            size: 14
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'Distribusi Pegawai per Jabatan',
                    font: {
                        size: 18
                    }
                }
            }
        }
    });

    // Chart Jenis
    const ctxJenis = document.getElementById('pegawaiChartJenis').getContext('2d');
    const pegawaiChartJenis = new Chart(ctxJenis, {
        type: 'bar',
        responsive: true,
        maintainAspectRatio: false,
        data: {
            labels: @json($labelsJenis),
            datasets: [{
                label: 'Jumlah Pegawai',
                data: @json($valuesJenis),
                backgroundColor: [
                    '#4e73df', 
                    '#f6c23e'  
                ],
                borderColor: '#fff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                title: {
                    display: true,
                    text: 'Distribusi Pegawai per Jenis',
                    font: {
                        size: 18
                    }
                }
            }
        }
    });
    // CHART UNIT
    // CHART UNIT
    const ctxUnit = document.getElementById('pegawaiChartUnit').getContext('2d');
    new Chart(ctxUnit, {
        type: 'doughnut',
        data: {
            labels: @json($labelsUnit),
            datasets: [{
                label: 'Jumlah Pegawai',
                data: @json($valuesUnit),
                backgroundColor: [
                    '#4e73df',
                    '#1cc88a',
                    '#36b9cc',
                    '#f6c23e',
                    '#e74a3b',
                    '#858796',
                    '#20c997'
                ],
                borderColor: '#fff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        font: {
                            size: 14
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'Distribusi Pegawai per Unit',
                    font: {
                        size: 18
                    }
                }
            }
        }
    });
</script>
@endsection