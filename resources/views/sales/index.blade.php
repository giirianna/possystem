@extends('layouts.app')

@section('title', 'Penjualan (POS)')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Penjualan (POS)</h5>
                    <a href="{{ route('sales.create') }}" class="btn btn-primary btn-sm">+ Transaksi Baru</a>
                </div>
                <div class="card-body">
                    @if($sales->count())
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nomor Penjualan</th>
                                        <th>Pelanggan</th>
                                        <th>Kas</th>
                                        <th>Tanggal</th>
                                        <th>Total</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($sales as $sale)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $sale->sale_number }}</td>
                                            <td>{{ $sale->customer?->name ?? 'Umum' }}</td>
                                            <td>{{ $sale->cash->name }}</td>
                                            <td>{{ $sale->sale_date }}</td>
                                            <td>Rp {{ number_format($sale->total_cost, 0, ',', '.') }}</td>
                                            <td>
                                                <a href="{{ route('sales.show', $sale->id) }}" class="btn btn-sm btn-info">Detail</a>
                                                <a href="{{ route('sales.edit', $sale->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                                <form action="{{ route('sales.destroy', $sale->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus penjualan ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info">Belum ada penjualan.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection