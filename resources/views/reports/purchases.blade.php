@extends('layouts.app')
@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5>Laporan Pembelian</h5>
            <a href="{{ route('reports.purchases.pdf') }}" class="btn btn-success btn-sm">🖨️ Cetak PDF</a>
        </div>
        <div class="card-body">
            @if($purchases->isEmpty())
                <p class="text-center text-muted">Belum ada data pembelian.</p>
            @else
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No Faktur</th>
                            <th>Tanggal</th>
                            <th>Pemasok</th>
                            <th>Kas</th>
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
                            <td>{{ $purchase->cash->name }}</td>
                            <td>Rp {{ number_format($purchase->total_cost, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>
@endsection