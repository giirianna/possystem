@extends('layouts.app')

@section('title', 'Edit Transaksi Keuangan')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Edit Transaksi Keuangan</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('transactions.update', $transaction->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="date" class="form-label">Tanggal Transaksi</label>
                                    <input type="date" class="form-control" id="date" name="date" value="{{ old('date', $transaction->date) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="cash_id" class="form-label">Kas</label>
                                    <select class="form-select" id="cash_id" name="cash_id" required>
                                        <option value="">-- Pilih Kas --</option>
                                        @foreach($cashes as $cash)
                                            <option value="{{ $cash->id }}" {{ (old('cash_id') ?? $transaction->cash_id) == $cash->id ? 'selected' : '' }}>
                                                {{ $cash->name }} (Rp {{ number_format($cash->amount, 0, ',', '.') }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="transaction_category_id" class="form-label">Kategori</label>
                                    <select class="form-select" id="transaction_category_id" name="transaction_category_id" required>
                                        <option value="">-- Pilih Kategori --</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ (old('transaction_category_id') ?? $transaction->transaction_category_id) == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }} ({{ $category->parent_type == 'in' ? 'Kas Masuk' : 'Kas Keluar' }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Nama Transaksi</label>
                                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $transaction->name) }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="amount" class="form-label">Jumlah (Rp)</label>
                                    <input type="number" class="form-control" id="amount" name="amount" value="{{ old('amount', $transaction->amount) }}" min="0" step="100" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="description" class="form-label">Catatan</label>
                                    <textarea class="form-control" id="description" name="description" rows="2">{{ old('description', $transaction->description) }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-success">Perbarui Transaksi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection