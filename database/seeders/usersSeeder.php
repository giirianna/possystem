<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Anggi',
            'username' => 'anggi',
            'email' => 'anggi@example.com',
            'password' => bcrypt('password123'),
            'status' => true,         
            'status_display' => 'Aktif',
        ]);
    }
}