@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h1 class="mt-4">Dashboard</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Dashboard Inventory Barang</li>
</ol>

<!-- Card Statistik -->
<div class="row">
    <div class="col-xl-3 col-md-6">
        <div class="card bg-primary text-white mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Total Barang</div>
                        <div class="h5 mb-0 font-weight-bold">{{ $totalBarang }}</div>
                    </div>
                    <div class="text-white-50">
                        <i class="fas fa-box fa-2x"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="{{ route('stock.index') }}">Lihat Detail</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card bg-success text-white mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Total Stock</div>
                        <div class="h5 mb-0 font-weight-bold">{{ number_format($totalStock) }}</div>
                    </div>
                    <div class="text-white-50">
                        <i class="fas fa-cubes fa-2x"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="{{ route('stock.index') }}">Lihat Detail</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card bg-info text-white mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Barang Masuk (Bulan Ini)</div>
                        <div class="h5 mb-0 font-weight-bold">{{ number_format($masukBulanIni) }}</div>
                    </div>
                    <div class="text-white-50">
                        <i class="fas fa-sign-in-alt fa-2x"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="{{ route('masuk.index') }}">Lihat Detail</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card bg-warning text-white mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Barang Keluar (Bulan Ini)</div>
                        <div class="h5 mb-0 font-weight-bold">{{ number_format($keluarBulanIni) }}</div>
                    </div>
                    <div class="text-white-50">
                        <i class="fas fa-sign-out-alt fa-2x"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="{{ route('keluar.index') }}">Lihat Detail</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>
</div>

<!-- Charts -->
<div class="row">
    <!-- Bar Chart - Stock per Barang -->
    <div class="col-xl-6">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-chart-bar me-1"></i>
                Top 10 Stock Barang
            </div>
            <div class="card-body">
                <canvas id="barChart" width="100%" height="100"></canvas>
            </div>
        </div>
    </div>

    <!-- Line Chart - Trend 6 Bulan -->
    <div class="col-xl-6">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-chart-line me-1"></i>
                Trend Barang Masuk & Keluar (6 Bulan Terakhir)
            </div>
            <div class="card-body">
                <canvas id="lineChart" width="100%" height="100"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Tables -->
<div class="row">
    <!-- Stock Menipis -->
    <div class="col-xl-6">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-exclamation-triangle me-1"></i>
                Stock Menipis (< 10)
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Nama Barang</th>
                            <th>Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stockMenipis as $item)
                        <tr>
                            <td>{{ $item->namabarang }}</td>
                            <td><span class="badge bg-danger">{{ $item->stock }}</span></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="2" class="text-center">Semua stock aman! 🎉</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Barang Terlaris -->
    <div class="col-xl-6">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-fire me-1"></i>
                Top 5 Barang Terlaris
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Nama Barang</th>
                            <th>Total Keluar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($barangTerlaris as $item)
                        <tr>
                            <td>{{ $item->namabarang }}</td>
                            <td><span class="badge bg-success">{{ number_format($item->total) }}</span></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="2" class="text-center">Belum ada data barang keluar</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

// Bar Chart - Stock per Barang
const barCtx = document.getElementById('barChart').getContext('2d');

// ✅ Data langsung dari PHP
const chartLabels = {!! json_encode($chartStock->pluck('namabarang')->toArray()) !!};
const chartData = {!! json_encode($chartStock->pluck('stock')->toArray()) !!};

console.log('DEBUG - Labels:', chartLabels);
console.log('DEBUG - Data:', chartData);

const barChart = new Chart(barCtx, {
    type: 'bar',
    data: {
        labels: chartLabels,
        datasets: [{
            label: 'Jumlah Stock',
            data: chartData,
            backgroundColor: 'rgba(54, 162, 235, 0.7)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true,
                position: 'top'
            }
        },
        scales: {
                y: {
                    beginAtZero: true,
                    // ✅ BIARKAN CHART.JS AUTO-CALCULATE
                    ticks: {
                        padding: 10,
                        precision: 0
                    }
                },
                x: {
                    ticks: {
                        padding: 5,
                        maxRotation: 45,
                        minRotation: 0
                    }
                }
            }
    }
});


// Line Chart - Trend 6 Bulan
const lineCtx = document.getElementById('lineChart').getContext('2d');
const lineChart = new Chart(lineCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode(array_column($trendData, 'bulan')) !!},
        datasets: [
            {
                label: 'Barang Masuk',
                data: {!! json_encode(array_column($trendData, 'masuk')) !!},
                borderColor: 'rgba(75, 192, 192, 1)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                tension: 0.4,
                fill: true
            },
            {
                label: 'Barang Keluar',
                data: {!! json_encode(array_column($trendData, 'keluar')) !!},
                borderColor: 'rgba(255, 99, 132, 1)',
                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                tension: 0.4,
                fill: true
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true,
                position: 'top',
                labels: {
                    padding: 15,
                    font: {
                        size: 12
                    },
                    usePointStyle: true
                }
            },
            tooltip: {
                mode: 'index',
                intersect: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    padding: 10,
                    precision: 0,
                    callback: function(value) {
                        return value;
                    }
                }
            },
            x: {
                ticks: { padding: 5 }
            }
        }
    }
});

</script>
@endpush
