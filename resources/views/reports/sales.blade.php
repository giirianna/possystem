@extends('layouts.app')
@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5>Laporan Penjualan</h5>
            <a href="{{ route('reports.sales.pdf') }}" class="btn btn-success btn-sm">🖨️ Cetak PDF</a>
        </div>
        <div class="card-body">
            @if($sales->isEmpty())
                <p class="text-center text-muted">Belum ada data penjualan.</p>
            @else
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No Invoice</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Kas</th>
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
                            <td>{{ $sale->cash->name }}</td>
                            <td>Rp {{ number_format($sale->total_cost, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>
@endsection