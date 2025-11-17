<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;
use App\Models\CustomerCategory;

class CustomersSeeder extends Seeder
{
    public function run(): void
    {
        $category = CustomerCategory::first();
        if (!$category) {
            // Jika belum ada kategori pelanggan, buat satu dulu (opsional, tapi aman)
            $category = CustomerCategory::create(['name' => 'Umum']);
        }

        Customer::create([
            'name' => 'Pelanggan Umum', // ✅ Ini wajib diisi!
            'email' => 'pelanggan@example.com',
            'phone' => '081234567890',
            'customer_category_id' => $category->id,
        ]);
    }
}