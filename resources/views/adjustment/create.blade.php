@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Buat Penyesuaian Stok Baru</h2>
    <form action="{{ route('adjustment.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Tanggal Adjustment</label>
            <input type="date" name="adjustment_date" class="form-control" value="{{ old('adjustment_date', now()->toDateString()) }}" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi (Opsional)</label>
            <textarea name="description" class="form-control">{{ old('description') }}</textarea>
        </div>

        <h4>Detail Produk</h4>
        @foreach($products as $product)
        <div class="card mb-2 p-3">
            <input type="hidden" name="products[{{ $product->id }}][product_id]" value="{{ $product->id }}">
            <strong>{{ $product->name }} (Kode: {{ $product->product_code }})</strong><br>
            Stok Saat Ini: <span class="badge bg-secondary">{{ $product->base_stock }}</span><br>

            <div class="row mt-2">
                <div class="col-md-4">
                    <label>Kuantitas Perubahan</label>
                    <input type="number" name="products[{{ $product->id }}][quantity]" 
                           class="form-control" 
                           value="{{ old("products.{$product->id}.quantity", 0) }}" 
                           placeholder="Contoh: -5 (kerusakan), +3 (temuan)">
                </div>
                <div class="col-md-8">
                    <label>Alasan</label>
                    <input type="text" name="products[{{ $product->id }}][reason]" 
                           class="form-control" 
                           placeholder="Kerusakan, kehilangan, temuan, dll"
                           value="{{ old("products.{$product->id}.reason") }}" required>
                </div>
            </div>
        </div>
        @endforeach

        <div class="mt-3">
            <button type="submit" class="btn btn-success">Simpan Adjustment</button>
            <a href="{{ route('adjustment.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection