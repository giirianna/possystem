@extends('layouts.app')

@section('title', 'Edit Profil Toko')

@section('content')
<div class="container">
    <h3>Edit Profil Toko / Perusahaan</h3>

    <form action="{{ route('profile.update', $profile->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Form Fields -->
        <div class="row">
            <div class="col-md-3">
                @if($profile->logo)
                <img src="{{ asset('storage/' . $profile->logo) }}" alt="Logo" class="img-fluid mb-3" style="max-height: 150px;">
                @else
                <p>No Logo</p>
                @endif
                <div class="mb-3">
                    <label for="logo" class="form-label">Upload Logo</label>
                    <input type="file" name="logo" id="logo" class="form-control @error('logo') is-invalid @enderror">
                    @error('logo')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                @if($profile->banner)
                <img src="{{ asset('storage/' . $profile->banner) }}" alt="Banner" class="img-fluid mb-3" style="max-height: 150px;">
                @else
                <p>No Banner</p>
                @endif
                <div class="mb-3">
                    <label for="banner" class="form-label">Upload Banner</label>
                    <input type="file" name="banner" id="banner" class="form-control @error('banner') is-invalid @enderror">
                    @error('banner')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="col-md-9">
                <div class="mb-3">
                    <label for="profile_name" class="form-label">Nama Toko</label>
                    <input type="text" name="profile_name" id="profile_name" class="form-control @error('profile_name') is-invalid @enderror" value="{{ old('profile_name', $profile->profile_name) }}" required>
                    @error('profile_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="alias" class="form-label">Alias</label>
                    <input type="text" name="alias" id="alias" class="form-control @error('alias') is-invalid @enderror" value="{{ old('alias', $profile->alias) }}">
                    @error('alias')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="identity_number" class="form-label">NPWP</label>
                    <input type="text" name="identity_number" id="identity_number" class="form-control @error('identity_number') is-invalid @enderror" value="{{ old('identity_number', $profile->identity_number) }}">
                    @error('identity_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label">Alamat</label>
                    <textarea name="address" id="address" rows="3" class="form-control @error('address') is-invalid @enderror">{{ old('address', $profile->address) }}</textarea>
                    @error('address')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row mb-3">
                    <div class="col">
                        <label for="phone_number" class="form-label">Telepon</label>
                        <input type="text" name="phone_number" id="phone_number" class="form-control @error('phone_number') is-invalid @enderror" value="{{ old('phone_number', $profile->phone_number) }}">
                        @error('phone_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col">
                        <label for="whatsapp_number" class="form-label">WhatsApp</label>
                        <input type="text" name="whatsapp_number" id="whatsapp_number" class="form-control @error('whatsapp_number') is-invalid @enderror" value="{{ old('whatsapp_number', $profile->whatsapp_number) }}">
                        @error('whatsapp_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $profile->email) }}">
                    @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="website" class="form-label">Website</label>
                    <input type="url" name="website" id="website" class="form-control @error('website') is-invalid @enderror" value="{{ old('website', $profile->website) }}">
                    @error('website')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description_1" class="form-label">Deskripsi 1</label>
                    <textarea name="description_1" id="description_1" rows="4" class="form-control @error('description_1') is-invalid @enderror">{{ old('description_1', $profile->description_1) }}</textarea>
                    @error('description_1')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-success">Simpan Profil</button>
                <a href="{{ route('profile.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </div>
    </form>
</div>
@endsection