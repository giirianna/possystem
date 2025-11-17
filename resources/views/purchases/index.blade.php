@extends('layouts.app')

@section('title', 'Daftar Pembelian')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Daftar Pembelian</h5>
                    <a href="{{ route('purchases.create') }}" class="btn btn-primary btn-sm">+ Tambah Pembelian</a>
                </div>
                <div class="card-body">
                    @if($purchases->count())
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>No Pembelian</th>
                                        <th>Supplier</th>
                                        <th>Kas</th>
                                        <th>Tanggal</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Jenis Pembayaran</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($purchases as $purchase)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $purchase->purchase_number }}</td>
                                            <td>{{ $purchase->supplier->name }}</td>
                                            <td>{{ $purchase->cash->name }}</td>
                                            <td>{{ $purchase->purchase_date }}</td>
                                            <td>Rp {{ number_format($purchase->total_cost, 0, ',', '.') }}</td>
                                            <td>{{ ucfirst($purchase->status) }}</td>
                                            <td>{{ $purchase->type_payment ?? '-' }}</td>
                                            <td>
                                                <a href="{{ route('purchases.edit', $purchase->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                                <form action="{{ route('purchases.destroy', $purchase->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus pembelian ini?')">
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
                        <div class="alert alert-info">Belum ada pembelian.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection