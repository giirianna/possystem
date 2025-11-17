@extends('layouts.app')

@section('title', 'Dashboard - Point of Sale')

@section('content')
<div class="container-fluid content-inner mt-n5 py-0">
    <div class="row">
        <!-- Statistik Utama -->
        <div class="col-md-12 col-lg-12">
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-3 mb-4">
                <div class="col">
                    <div class="card border-start border-primary border-4">
                        <div class="card-body">
                            <h6 class="text-muted">Total Penjualan Hari Ini</h6>
                            <h4 class="mb-0">Rp {{ number_format(isset($stats['today_sales']) ? $stats['today_sales'] : 0, 0, ',', '.') }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card border-start border-success border-4">
                        <div class="card-body">
                            <h6 class="text-muted">Total Produk</h6>
                            <h4 class="mb-0">{{ isset($stats['total_products']) ? $stats['total_products'] : 0 }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card border-start border-info border-4">
                        <div class="card-body">
                            <h6 class="text-muted">Pelanggan</h6>
                            <h4 class="mb-0">{{ isset($stats['total_customers']) ? $stats['total_customers'] : 0 }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card border-start border-warning border-4">
                        <div class="card-body">
                            <h6 class="text-muted">Stok Menipis</h6>
                            <h4 class="mb-0">{{ isset($stats['low_stock_count']) ? $stats['low_stock_count'] : 0 }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grafik & Aktivitas -->
        <div class="col-md-12 col-lg-8">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Grafik Penjualan 30 Hari Terakhir</h5>
                    <small class="text-muted">Berdasarkan transaksi</small>
                </div>
                <div class="card-body">
                    <canvas id="salesChart" height="200"></canvas>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Aktivitas Terbaru</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        @if(isset($activities) && count($activities) > 0)
                            @foreach($activities as $activity)
                                <li class="list-group-item d-flex justify-content-between align-items-start">
                                    <div class="ms-2 me-auto">
                                        <div class="fw-bold">{{ $activity['title'] }}</div>
                                        <div>{{ $activity['description'] }}</div>
                                    </div>
                                    <span class="badge 
                                        @if($activity['type'] === 'sale') bg-primary
                                        @elseif($activity['type'] === 'purchase') bg-info
                                        @elseif($activity['type'] === 'adjustment') bg-warning
                                        @else bg-secondary @endif
                                        rounded-pill">{{ $activity['time'] }}</span>
                                </li>
                            @endforeach
                        @else
                            <li class="list-group-item text-center text-muted">Tidak ada aktivitas terbaru.</li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>

        <!-- Info Tambahan -->
        <div class="col-md-12 col-lg-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Info Toko</h5>
                </div>
                <div class="card-body">
                    <p><strong>Nama Toko:</strong> {{ isset($storeInfo['name']) ? $storeInfo['name'] : 'Gracefull beauty' }}</p>
                    <p><strong>Alamat:</strong> {{ isset($storeInfo['address']) ? $storeInfo['address'] : 'Jl. Elang, Kota Tasikmalaya. Jawa Barat' }}</p>
                    <p><strong>Telepon:</strong> {{ isset($storeInfo['phone']) ? $storeInfo['phone'] : '081234567890' }}</p>
                    <p><strong>Email:</strong> {{ isset($storeInfo['email']) ? $storeInfo['email'] : 'info@gracefullbeauty.com' }}</p>
                </div>
            </div>

            <!-- Modul Cepat -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Modul Utama</h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('sales.index') }}" class="btn btn-outline-primary w-100 mb-2">POS / Penjualan</a>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-success w-100 mb-2">Produk</a>
                    <a href="{{ route('customers.index') }}" class="btn btn-outline-info w-100 mb-2">Pelanggan</a>
                    <a href="{{ route('suppliers.index') }}" class="btn btn-outline-warning w-100 mb-2">Supplier</a>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Laporan Cepat</h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('reports.sales') }}" class="btn btn-outline-primary w-100 mb-2">Laporan Penjualan</a>
                    <a href="{{ route('reports.purchases') }}" class="btn btn-outline-success w-100 mb-2">Laporan Pembelian</a>
                    <a href="{{ route('reports.profit-loss') }}" class="btn btn-outline-info w-100">Laba Rugi</a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json(isset($salesData['labels']) ? $salesData['labels'] : []),
            datasets: [{
                label: 'Penjualan (Rp)',
                data: @json(isset($salesData['data']) ? $salesData['data'] : []),
                borderColor: '#3a57e8',
                backgroundColor: 'rgba(58, 87, 232, 0.1)',
                tension: 0.3,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { 
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });
</script>
@endpush
@endsection