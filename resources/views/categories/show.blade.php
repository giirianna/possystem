@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
<div class="card hope-card">
    <div class="card-header">
        <h5>Tambah Kategori Baru</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('categories.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea class="form-control" id="description" name="description" rows="3">{{ old('description') }}</textarea>
            </div>
            <div class="mb-3">
                <label for="image" class="form-label">Gambar (Opsional)</label>
                <input type="file" class="form-control" id="image" name="image" accept="image/*">
            </div>
            <div class="mb-3">
                <label for="position" class="form-label">Posisi (Urutan)</label>
                <input type="number" class="form-control" id="position" name="position" value="{{ old('position') }}">
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success btn-hope">Simpan</button>
                <a href="{{ route('categories.index') }}" class="btn btn-secondary btn-hope">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection