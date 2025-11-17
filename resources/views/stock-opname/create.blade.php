@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Buat Stock Opname Baru</h2>
    <form action="{{ route('stock-opname.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Tanggal Opname</label>
            <input type="date" name="opname_date" class="form-control" value="{{ old('opname_date', now()->toDateString()) }}" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="description" class="form-control">{{ old('description') }}</textarea>
        </div>

        <h4>Detail Produk</h4>
        <div id="products-container">
            <!-- Akan diisi via JS atau hardcode jika sedikit -->
            @foreach($products as $product)
            <div class="card mb-2 p-2">
                <input type="hidden" name="products[{{ $product->id }}][product_id]" value="{{ $product->id }}">
                <strong>{{ $product->name }} (Stok Sistem: {{ $product->base_stock }})</strong><br>
                Stok Fisik:
                <input type="number" name="products[{{ $product->id }}][physical_stock]" 
                       class="form-control d-inline w-auto" 
                       value="{{ old("products.{$product->id}.physical_stock", $product->base_stock) }}" 
                       min="0" required>
                <br>
                Keterangan:
                <input type="text" name="products[{{ $product->id }}][description_detail]" 
                       class="form-control" 
                       placeholder="Opsional" 
                       value="{{ old("products.{$product->id}.description_detail") }}">
            </div>
            @endforeach
        </div>

        <button type="submit" class="btn btn-success">Simpan Opname</button>
        <a href="{{ route('stock-opname.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection