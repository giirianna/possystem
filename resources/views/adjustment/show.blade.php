@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Detail Adjustment: {{ $adjustment->adjustment_number }}</h2>
    <p><strong>Tanggal:</strong> {{ $adjustment->adjustment_date->format('d-m-Y') }}</p>
    <p><strong>Deskripsi:</strong> {{ $adjustment->description ?? '-' }}</p>

    <h4>Detail Produk</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Kode</th>
                <th>Kuantitas</th>
                <th>Alasan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($adjustment->details as $detail)
            <tr>
                <td>{{ $detail->name }}</td>
                <td>{{ $detail->product_code }}</td>
                <td>
                    <span class="{{ $detail->quantity > 0 ? 'text-success' : 'text-danger' }}">
                        {{ $detail->quantity > 0 ? '+' : '' }}{{ $detail->quantity }}
                    </span>
                </td>
                <td>{{ $detail->reason }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('adjustment.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection