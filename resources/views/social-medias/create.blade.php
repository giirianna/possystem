@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Add Social Media</h2>
    <form action="{{ route('social-medias.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="profile_id" class="form-label">Profile</label>
            <select name="profile_id" id="profile_id" class="form-control" required>
                <option value="">Select Profile</option>
                @foreach($profiles as $profile)
                    <option value="{{ $profile->id }}">{{ $profile->profile_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" name="name" id="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label for="link" class="form-label">Link</label>
            <input type="url" name="link" id="link" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="image" class="form-label">Image</label>
            <input type="file" name="image" id="image" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Save</button>
        <a href="{{ route('social-medias.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection