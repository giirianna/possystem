@extends('layouts.app')
@section('title', 'Laporan Laba Rugi')
@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5>Pendapatan</h5>
                    <h2>Rp {{ number_format($totalSales, 0, ',', '.') }}</h2>
                    <small>{{ $sales->count() }} Transaksi Penjualan</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h5>Pengeluaran</h5>
                    <h2>Rp {{ number_format($totalPurchases, 0, ',', '.') }}</h2>
                    <small>{{ $purchases->count() }} Transaksi Pembelian</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card {{ $profit >= 0 ? 'bg-success' : 'bg-warning' }} text-white">
                <div class="card-body">
                    <h5>Laba Bersih</h5>
                    <h2>Rp {{ number_format($profit, 0, ',', '.') }}</h2>
                    <small>{{ $profit >= 0 ? 'Laba' : 'Rugi' }}</small>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5>Detail Transaksi</h5>
            <span class="badge bg-info">Data dihitung otomatis dari penjualan & pembelian</span>
        </div>
        <div class="card-body">
            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="sales-tab" data-bs-toggle="tab" data-bs-target="#sales" type="button">Penjualan ({{ $sales->count() }})</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="purchases-tab" data-bs-toggle="tab" data-bs-target="#purchases" type="button">Pembelian ({{ $purchases->count() }})</button>
                </li>
            </ul>
            <div class="tab-content mt-3" id="myTabContent">
                <!-- Penjualan -->
                <div class="tab-pane fade show active" id="sales" role="tabpanel">
                    @if($sales->isEmpty())
                        <p class="text-center text-muted">Belum ada penjualan.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>No Invoice</th>
                                        <th>Tanggal</th>
                                        <th>Pelanggan</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($sales as $sale)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $sale->order_number }}</td>
                                        <td>{{ $sale->order_date?->format('d-m-Y') }}</td>
                                        <td>{{ $sale->customer?->name ?? 'Umum' }}</td>
                                        <td class="text-success">+ Rp {{ number_format($sale->total_cost, 0, ',', '.') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

                <!-- Pembelian -->
                <div class="tab-pane fade" id="purchases" role="tabpanel">
                    @if($purchases->isEmpty())
                        <p class="text-center text-muted">Belum ada pembelian.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>No Faktur</th>
                                        <th>Tanggal</th>
                                        <th>Pemasok</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($purchases as $purchase)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $purchase->purchase_number }}</td>
                                        <td>{{ $purchase->purchase_date?->format('d-m-Y') }}</td>
                                        <td>{{ $purchase->supplier->name }}</td>
                                        <td class="text-danger">- Rp {{ number_format($purchase->total_cost, 0, ',', '.') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection