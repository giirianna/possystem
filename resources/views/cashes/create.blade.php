@extends('layouts.app')

@section('title', 'Tambah Kas Baru')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Tambah Kas Baru</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('cashes.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Kas</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required placeholder="Contoh: Kas Utama, Kas Kecil">
                        </div>

                        <div class="mb-3">
                            <label for="amount" class="form-label">Jumlah Saldo (Rp)</label>
                            <input type="number" class="form-control" id="amount" name="amount" value="{{ old('amount', 0) }}" min="0" step="100" required>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('cashes.index') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">Simpan Kas</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection