@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <div class="d-slider1 overflow-hidden">
            <ul class="swiper-wrapper list-inline m-0 p-0 mb-2">
                <li class="swiper-slide card card-slide">
                    <div class="card-body">
                        <div class="progress-widget">
                            <div class="circle-progress circle-progress-primary text-center" data-value="{{ $totalSalesPercentage ?? 90 }}">
                                <svg class="icon-24" viewBox="0 0 24 24">
                                    <path fill="currentColor" d="M5,17.59L15.59,7H9V5H19V15H17V8.41L6.41,19L5,17.59Z" />
                                </svg>
                            </div>
                            <div class="progress-detail">
                                <p class="mb-2">Total Sales</p>
                                <h4 class="counter">Rp {{ number_format($totalSales ?? 0, 0, ',', '.') }}</h4>
                            </div>
                        </div>
                    </div>
                </li>
                <li class="swiper-slide card card-slide">
                    <div class="card-body">
                        <div class="progress-widget">
                            <div class="circle-progress circle-progress-info text-center" data-value="{{ $totalProfitPercentage ?? 80 }}">
                                <svg class="icon-24" viewBox="0 0 24 24">
                                    <path fill="currentColor" d="M19,6.41L17.59,5L7,15.59V9H5V19H15V17H8.41L19,6.41Z" />
                                </svg>
                            </div>
                            <div class="progress-detail">
                                <p class="mb-2">Total Profit</p>
                                <h4 class="counter">Rp {{ number_format($totalProfit ?? 0, 0, ',', '.') }}</h4>
                            </div>
                        </div>
                    </div>
                </li>
                <li class="swiper-slide card card-slide">
                    <div class="card-body">
                        <div class="progress-widget">
                            <div class="circle-progress circle-progress-primary text-center" data-value="70">
                                <svg class="icon-24" viewBox="0 0 24 24">
                                    <path fill="currentColor" d="M19,6.41L17.59,5L7,15.59V9H5V19H15V17H8.41L19,6.41Z" />
                                </svg>
                            </div>
                            <div class="progress-detail">
                                <p class="mb-2">Total Produk</p>
                                <h4 class="counter">{{ $totalProducts ?? 0 }}</h4>
                            </div>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </div>

    <div class="col-md-12 mt-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h5>Transaksi Terbaru</h5>
                <a href="{{ route('sales.create') }}" class="btn btn-primary btn-sm">+ Penjualan Baru</a>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $order->order_number }}</td>
                            <td>{{ $order->customer->name ?? 'Umum' }}</td>
                            <td>{{ $order->order_date }}</td>
                            <td>Rp {{ number_format($order->total_cost, 0, ',', '.') }}</td>
                            <td><span class="badge bg-success">{{ $order->status }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center">Belum ada transaksi</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection