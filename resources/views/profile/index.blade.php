@extends('layouts.app')

@section('title', 'Profil Toko')

@section('content')
<div class="container">
    <h3>Profil Toko / Perusahaan</h3>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card p-4 mt-3">
        <div class="row">
            <div class="col-md-3 text-center">
                @if($profile && $profile->logo)
                <img src="{{ asset('storage/' . $profile->logo) }}" alt="Logo" class="img-fluid rounded mb-3" style="max-height: 150px;">
                @else
                <div style="background-color: #ccc; height: 150px; line-height: 150px;">No Logo</div>
                @endif
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Nama Toko:</strong> {{ $profile->profile_name ?? '-' }}</p>
                        <p><strong>Alias:</strong> {{ $profile->alias ?? '-' }}</p>
                        <p><strong>NPWP:</strong> {{ $profile->identity_number ?? '-' }}</p>
                        <p><strong>Alamat:</strong> {{ $profile->address ?? '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Telepon:</strong> {{ $profile->phone_number ?? '-' }}</p>
                        <p><strong>WhatsApp:</strong> {{ $profile->whatsapp_number ?? '-' }}</p>
                        <p><strong>Email:</strong> {{ $profile->email ?? '-' }}</p>
                        <p><strong>Website:</strong>
                            @if($profile->website)
                            <a href="{{ $profile->website }}" target="_blank">{{ $profile->website }}</a>
                            @else
                            -
                            @endif
                        </p>
                    </div>
                </div>

                <p><strong>Deskripsi 1:</strong> {{ $profile->description_1 ?? '-' }}</p>

                <a href="{{ route('profile.edit', $profile->id) }}" class="btn btn-primary">Edit Profil</a>
            </div>
        </div>
    </div>
</div>
@endsection