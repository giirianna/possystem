@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Detail Stock Opname: {{ $stockOpname->opname_number }}</h2>
    <p><strong>Tanggal:</strong> {{ $stockOpname->opname_date->format('d-m-Y') }}</p>
    <p><strong>Deskripsi:</strong> {{ $stockOpname->description ?? '-' }}</p>

    <h4>Detail Produk</h4>
    <table class="table">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Stok Sistem</th>
                <th>Stok Fisik</th>
                <th>Selisih</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($stockOpname->details as $detail)
            <tr>
                <td>{{ $detail->product->name ?? '—' }}</td>
                <td>{{ $detail->system_stock }}</td>
                <td>{{ $detail->physical_stock }}</td>
                <td class="{{ $detail->difference > 0 ? 'text-success' : ($detail->difference < 0 ? 'text-danger' : '') }}">
                    {{ $detail->difference }}
                </td>
                <td>{{ $detail->description_detail ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('stock-opname.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection