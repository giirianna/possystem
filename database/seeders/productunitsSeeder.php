<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Unit;
use App\Models\ProductUnit;

class ProductUnitsSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();
        $units = Unit::all();

        foreach ($products as $product) {
            // Base unit
            $baseUnit = $units->first();
            ProductUnit::create([
                'product_id' => $product->id,
                'unit_id' => $baseUnit->id,
                'conversion_factor' => 1,
                'purchase_price' => rand(5000, 50000),
                'cost_price' => rand(6000, 60000),
                'price_before_discount' => rand(10000, 100000),
                'is_base' => true,
            ]);

            // Optional: add another unit
            if ($units->count() > 1) {
                $otherUnit = $units->skip(1)->first();
                ProductUnit::create([
                    'product_id' => $product->id,
                    'unit_id' => $otherUnit->id,
                    'conversion_factor' => 10,
                    'purchase_price' => rand(45000, 450000),
                    'cost_price' => rand(50000, 500000),
                    'price_before_discount' => rand(90000, 900000),
                    'is_base' => false,
                ]);
            }
        }
    }
}