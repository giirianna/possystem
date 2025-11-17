<?php

namespace App\Http\Controllers;

use App\Models\SocialMedia;
use App\Models\Profile; // Untuk dropdown
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SocialMediaController extends Controller
{
    public function index()
    {
        $socialMedias = SocialMedia::with('profile')->get(); // Eager load relasi
        return view('social-media.index', compact('socialMedias'));
    }

    public function create()
    {
        $profiles = Profile::all(); // Ambil semua profile untuk dropdown
        return view('social-media.create', compact('profiles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'profile_id' => 'required|exists:profiles,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'link' => 'required|url',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('image');
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('social-media', 'public');
        }

        SocialMedia::create($data);

        return redirect()->route('social-media.index')->with('success', 'Social Media added successfully.');
    }

    public function show(SocialMedia $socialMedia)
    {
        return view('social-media.show', compact('socialMedia'));
    }

    public function edit(SocialMedia $socialMedia)
    {
        $profiles = Profile::all();
        return view('social-media.edit', compact('socialMedia', 'profiles'));
    }

    public function update(Request $request, SocialMedia $socialMedia)
    {
        $request->validate([
            'profile_id' => 'required|exists:profiles,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'link' => 'required|url',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('image');
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($socialMedia->image) {
                Storage::disk('public')->delete($socialMedia->image);
            }
            $data['image'] = $request->file('image')->store('social-media', 'public');
        }

        $socialMedia->update($data);

        return redirect()->route('social-media.index')->with('success', 'Social Media updated successfully.');
    }

    public function destroy(SocialMedia $socialMedia)
    {
        // Hapus gambar jika ada
        if ($socialMedia->image) {
            Storage::disk('public')->delete($socialMedia->image);
        }
        $socialMedia->delete();

        return redirect()->route('social-media.index')->with('success', 'Social Media deleted successfully.');
    }
}