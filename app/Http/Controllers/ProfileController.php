<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    public function index()
    {
        // Ambil satu profile (asumsi hanya 1 profile toko)
        $profile = Profile::first();

        return view('profile.index', compact('profile'));
    }

    public function edit()
    {
        $profile = Profile::first();
        return view('profile.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $profile = Profile::first();

        // Validasi form
        $request->validate([
            'profile_name' => 'required|string|max:255',
            'alias' => 'nullable|string|max:255',
            'identity_number' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:500',
            'phone_number' => 'nullable|string|max:20',
            'whatsapp_number' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|url|max:255',
            'description_1' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'logo_dark' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
            // tambahan fields lain bisa ditambahkan sesuai kebutuhan
        ]);

        $data = $request->only([
            'profile_name', 'alias', 'identity_number', 'address', 'phone_number', 'whatsapp_number', 'email', 'website', 'description_1'
        ]);

        // Upload file foto jika ada
        if ($request->hasFile('logo')) {
            if ($profile->logo && Storage::exists($profile->logo)) {
                Storage::delete($profile->logo);
            }
            $data['logo'] = $request->file('logo')->store('profile_images');
        }

        if ($request->hasFile('logo_dark')) {
            if ($profile->logo_dark && Storage::exists($profile->logo_dark)) {
                Storage::delete($profile->logo_dark);
            }
            $data['logo_dark'] = $request->file('logo_dark')->store('profile_images');
        }

        if ($request->hasFile('banner')) {
            if ($profile->banner && Storage::exists($profile->banner)) {
                Storage::delete($profile->banner);
            }
            $data['banner'] = $request->file('banner')->store('profile_images');
        }

        $profile->update($data);

        return redirect()->route('profile.index')->with('success', 'Profil toko berhasil diperbarui.');
    }
}
