@extends('layouts.app')

@section('title', 'Edit Akun Media Sosial')

@section('content')
<div class="container-fluid">
    <h3>Edit Akun Media Sosial</h3>

    <form action="{{ route('social-media.update', $socialMedium->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="profile_id" class="form-label">Profil Toko</label>
            <select name="profile_id" id="profile_id" class="form-select" required>
                @foreach($profiles as $profile)
                <option value="{{ $profile->id }}" {{ $profile->id == $socialMedium->profile_id ? 'selected' : '' }}>
                    {{ $profile->profile_name }}
                </option>
                @endforeach
            </select>
            @error('profile_id')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">Platform</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $socialMedium->name) }}" required>
            @error('name')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Deskripsi</label>
            <textarea name="description" id="description" class="form-control">{{ old('description', $socialMedium->description) }}</textarea>
            @error('description')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="link" class="form-label">Link</label>
            <input type="url" name="link" id="link" class="form-control" value="{{ old('link', $socialMedium->link) }}">
            @error('link')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Gambar (opsional)</label>
            @if($socialMedium->image)
            <div class="mb-2">
                <img src="{{ asset('storage/' . $socialMedium->image) }}" alt="Gambar" style="max-height: 100px;">
            </div>
            @endif
            <input type="file" name="image" id="image" class="form-control">
            @error('image')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('social-media.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection