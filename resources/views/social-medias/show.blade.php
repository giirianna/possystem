@extends('layouts.app')

@section('title', 'View Social Media')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="iq-card iq-card-block iq-card-stretch">
            <div class="iq-card-header">
                <h4 class="card-title">Social Media Details</h4>
                <a href="{{ route('social-medias.edit', $socialMedia) }}" class="btn btn-warning">Edit</a>
                <a href="{{ route('social-medias.index') }}" class="btn btn-secondary">Back</a>
            </div>
            <div class="iq-card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Name:</strong> {{ $socialMedia->name }}</p>
                        <p><strong>Description:</strong> {{ $socialMedia->description ?? 'N/A' }}</p>
                        <p><strong>Link:</strong> <a href="{{ $socialMedia->link }}" target="_blank">{{ $socialMedia->link }}</a></p>
                        <p><strong>Profile:</strong> {{ $socialMedia->profile?->profile_name ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6">
                        @if ($socialMedia->image)
                            <img src="{{ Storage::url($socialMedia->image) }}" alt="Social Media Icon" class="img-fluid" style="max-width: 200px;">
                        @else
                            <p>No Image</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
