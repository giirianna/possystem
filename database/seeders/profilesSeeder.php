<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Profile;

class ProfilesSeeder extends Seeder
{
    public function run(): void
    {
        Profile::create([
            'profile_name' => 'Toko Sejahtera',
            'alias' => 'TS',
            'identity_number' => '1234567890',
            'address' => 'Jl. Merdeka No. 123',
            'phone_number' => '081234567890',
            'whatsapp_number' => '081234567890',
            'email' => 'info@toko-sejahtera.com',
            'website' => 'https://toko-sejahtera.com',
            'theme' => 'light',
            'theme_color' => 'blue',
        ]);
    }
}