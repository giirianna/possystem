<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Adjustment;
use App\Models\Product;
use App\Models\AdjustmentDetail;

class AdjustmentsSeeder extends Seeder
{
    public function run(): void
    {
        $product = Product::first();
        if (!$product) {
            $this->command->warn('Tidak ada produk. Lewati seeder Adjustment.');
            return;
        }

        $adjustment = Adjustment::create([
            'adjustment_number' => 'ADJ' . now()->format('ymd') . rand(10, 99),
            'adjustment_date'   => now()->toDateString(),
            'description'       => 'Penyesuaian stok awal',
            'total'             => 0,
        ]);

        AdjustmentDetail::create([
            'adjustment_id' => $adjustment->id,
            'product_id'    => $product->id,
            'name'          => $product->name,
            'product_code'  => $product->product_code,
            'quantity'      => -3,
            'reason'        => 'Kerusakan fisik',
        ]);
    }
}