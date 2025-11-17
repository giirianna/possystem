<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StockOpname;
use App\Models\Product;
use App\Models\Category;
use App\Models\Unit;
use App\Models\StockOpnameDetail;

class StockOpnameDetailsSeeder extends Seeder
{
    public function run(): void
    {
        // Nonaktifkan mass assignment sementara
        StockOpnameDetail::unguard();

        // === 1. Pastikan Category tersedia ===
        if (!Category::count()) {
            $this->command->warn('⚠️ Tidak ada kategori. Membuat kategori "Umum"...');
            Category::create(['name' => 'Umum', 'slug' => 'umum']);
        }

        // === 2. Pastikan Unit tersedia ===
        if (!Unit::count()) {
            $this->command->warn('⚠️ Tidak ada satuan. Membuat satuan "Pcs"...');
            Unit::create(['name' => 'Pcs']);
        }

        // === 3. Pastikan Product tersedia ===
        if (!Product::count()) {
            $this->command->warn('⚠️ Tidak ada produk. Membuat produk dummy...');
            $category = Category::first();
            $unit = Unit::first();
            Product::create([
                'product_code' => 'PRD-DUMMY-' . now()->format('ymd'),
                'barcode' => 'BC-DUMMY-' . rand(100000, 999999),
                'name' => 'Produk Dummy untuk Stock Opname',
                'slug' => 'produk-dummy-stock-opname',
                'category_id' => $category->id,
                'base_stock' => 50,
                'status_active' => true,
                'base_unit_id' => $unit->id,
            ]);
        }

        // === 4. Pastikan StockOpname tersedia ===
        if (!StockOpname::count()) {
            $this->command->warn('⚠️ Tidak ada stock opname. Membuat stock opname otomatis...');
            StockOpname::create([
                'opname_number' => 'OPN' . now()->format('ymd') . str_pad(rand(10, 99), 2, '0', STR_PAD_LEFT),
                'opname_date'   => now()->toDateString(),
                'description'   => 'Stock opname otomatis untuk seeder detail',
                'image'         => null,
            ]);
        }

        // === 5. Ambil data yang dibutuhkan ===
        $opname = StockOpname::first();
        $product = Product::first();

        // === 6. Cek apakah detail sudah ada (hindari duplikat) ===
        if (StockOpnameDetail::where('stock_opname_id', $opname->id)
                             ->where('product_id', $product->id)
                             ->exists()) {
            $this->command->warn('⚠️ Detail stock opname untuk produk ini sudah ada. Dilewati.');
            return;
        }

        // === 7. Buat StockOpnameDetail ===
        StockOpnameDetail::create([
            'stock_opname_id' => $opname->id,
            'product_id'      => $product->id,
            'system_stock'    => $product->base_stock,
            'physical_stock'  => max(0, $product->base_stock - 2),
            'difference'      => -2,
        ]);

        $this->command->info('✅ StockOpnameDetail berhasil dibuat!');
    }
}