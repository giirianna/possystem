@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Social Media</h2>
    <form action="{{ route('social-medias.update', $socialMedia->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="profile_id" class="form-label">Profile</label>
            <select name="profile_id" id="profile_id" class="form-control" required>
                <option value="">Select Profile</option>
                @foreach($profiles as $profile)
                    <option value="{{ $profile->id }}" {{ $socialMedia->profile_id == $profile->id ? 'selected' : '' }}>
                        {{ $profile->profile_name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $socialMedia->name) }}" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-control">{{ old('description', $socialMedia->description) }}</textarea>
        </div>
        <div class="mb-3">
            <label for="link" class="form-label">Link</label>
            <input type="url" name="link" id="link" class="form-control" value="{{ old('link', $socialMedia->link) }}" required>
        </div>
        <div class="mb-3">
            @if($socialMedia->image)
                <img src="{{ asset('storage/' . $socialMedia->image) }}" alt="Current Image" width="100">
            @endif
            <label for="image" class="form-label">Change Image</label>
            <input type="file" name="image" id="image" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('social-medias.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection