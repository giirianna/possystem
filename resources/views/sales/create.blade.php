@extends('layouts.app')

@section('title', 'Tambah Akun Media Sosial')

@section('content')
<div class="container-fluid">
    <h3>Tambah Akun Media Sosial</h3>

    <form action="{{ route('social-media.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="profile_id" class="form-label">Profil Toko</label>
            <select name="profile_id" id="profile_id" class="form-select" required>
                @foreach($profiles as $profile)
                <option value="{{ $profile->id }}">{{ $profile->profile_name }}</option>
                @endforeach
            </select>
            @error('profile_id')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">Platform</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
            @error('name')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Deskripsi</label>
            <textarea name="description" id="description" class="form-control">{{ old('description') }}</textarea>
            @error('description')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="link" class="form-label">Link</label>
            <input type="url" name="link" id="link" class="form-control" value="{{ old('link') }}">
            @error('link')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Gambar (opsional)</label>
            <input type="file" name="image" id="image" class="form-control">
            @error('image')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('social-media.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection