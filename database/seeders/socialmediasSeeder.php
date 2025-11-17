<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SocialMedia;
use App\Models\Profile; // Pastikan model Profile diimpor

class SocialMediasSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil profile pertama
        $profile = Profile::first();
        if ($profile) {
            // Buat entri ke tabel 'social_medias' dengan kolom yang benar
            SocialMedia::create([
                'profile_id' => $profile->id,
                'name' => 'Instagram',
                'description' => 'Akun Instagram Toko Sejahtera',
                'link' => 'https://instagram.com/tokosejahtera',
                'image' => 'images/social/instagram.png', // Contoh path gambar
            ]);
            SocialMedia::create([
                'profile_id' => $profile->id,
                'name' => 'Facebook',
                'description' => 'Halaman Facebook Toko Sejahtera',
                'link' => 'https://facebook.com/tokosejahtera',
                'image' => 'images/social/facebook.png', // Contoh path gambar
            ]);
            // Tambahkan entri lain sesuai kebutuhan
        }
    }
}