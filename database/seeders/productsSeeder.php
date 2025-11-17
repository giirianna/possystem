<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\Unit; // ⬅️ Tambahkan ini

class ProductsSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all();
        $unit = Unit::first(); // ⬅️ Ambil unit pertama sebagai base unit

        if (!$unit) {
            // Jika belum ada unit, buat satu dulu (opsional, tapi aman)
            $unit = Unit::create(['name' => 'Pcs']);
        }

        foreach ($categories as $category) {
            Product::create([
                'product_code' => 'PRD' . now()->format('ymd') . rand(100, 999),
                'barcode' => 'BC' . rand(100000, 999999),
                'name' => 'Produk ' . $category->name . ' ' . rand(1, 10),
                'slug' => 'produk-' . str($category->name)->slug() . '-' . rand(1, 10),
                'category_id' => $category->id,
                'base_stock' => rand(10, 100),
                'status_active' => true,
                'base_unit_id' => $unit->id, // ✅ Ini yang hilang!
            ]);
        }
    }
}