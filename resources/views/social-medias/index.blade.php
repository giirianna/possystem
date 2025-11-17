@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Social Media</h2>
    <a href="{{ route('social-medias.create') }}" class="btn btn-primary mb-3">Add New</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Profile</th>
                <th>Name</th>
                <th>Link</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($socialMedias as $sm)
            <tr>
                <td>{{ $sm->id }}</td>
                <td>{{ $sm->profile->profile_name ?? 'N/A' }}</td>
                <td>{{ $sm->name }}</td>
                <td><a href="{{ $sm->link }}" target="_blank">{{ $sm->name }}</a></td>
                <td>
                    <a href="{{ route('social-medias.show', $sm->id) }}" class="btn btn-sm btn-info">View</a>
                    <a href="{{ route('social-medias.edit', $sm->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('social-medias.destroy', $sm->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection