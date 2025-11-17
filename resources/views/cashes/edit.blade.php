@extends('layouts.app')

@section('title', 'Edit Kas')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Edit Kas</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('cashes.update', $cash->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Kas</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $cash->name) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="amount" class="form-label">Jumlah Saldo (Rp)</label>
                            <input type="number" class="form-control" id="amount" name="amount" value="{{ old('amount', $cash->amount) }}" min="0" step="100" required>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('cashes.index') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-success">Perbarui Kas</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection