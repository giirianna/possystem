<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Adjustment;
use App\Models\AdjustmentDetail;
use App\Models\StockOpname;
use App\Models\StockOpnameDetail;
use App\Models\Product;

class StockManagementSeeder extends Seeder
{
    public function run()
    {
        // Pastikan ada produk dulu
        if (Product::count() === 0) {
            Product::factory()->create([
                'name' => 'Produk Contoh',
                'product_code' => 'PC001',
                'base_stock' => 100,
            ]);
        }

        $adjustment = Adjustment::create([
            'adjustment_number' => 'ADJ-001',
            'adjustment_date' => now()->toDateString(),
            'description' => 'Penyesuaian stok awal',
            'total' => 1,
        ]);

        AdjustmentDetail::create([
            'adjustment_id' => $adjustment->id,
            'product_id' => 1,
            'name' => 'Produk Contoh',
            'product_code' => 'PC001',
            'quantity' => 5,
            'reason' => 'Rusak',
        ]);

        $opname = StockOpname::create([
            'opname_number' => 'OPN-001',
            'opname_date' => now()->toDateString(),
            'description' => 'Opname bulanan',
        ]);

        StockOpnameDetail::create([
            'stock_opname_id' => $opname->id,
            'product_id' => 1,
            'system_stock' => 100,
            'physical_stock' => 95,
            'difference' => -5,
            'description_detail' => 'Barang hilang',
        ]);
    }
}