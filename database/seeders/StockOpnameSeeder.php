<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StockOpname;
use App\Models\Product;
use App\Models\StockOpnameDetail;

class StockOpnameSeeder extends Seeder
{
    public function run(): void
    {
        $product = Product::first();
        if (!$product) {
            $this->command->warn('Tidak ada produk. Lewati seeder StockOpname.');
            return;
        }

        $opname = StockOpname::create([
            'opname_number' => 'OPN' . now()->format('ymd') . rand(10, 99),
            'opname_date'   => now()->toDateString(),
            'description'   => 'Stock opname awal untuk testing',
        ]);

        StockOpnameDetail::create([
            'stock_opname_id' => $opname->id,
            'product_id'      => $product->id,
            'system_stock'    => $product->base_stock,
            'physical_stock'  => $product->base_stock - 2,
            'difference'      => -2,
        ]);
    }
}