<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductImage;

class ProductImagesSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::take(3)->get();
        foreach ($products as $product) {
            ProductImage::create([
                'product_id' => $product->id,
                'image' => 'default-product.jpg',
                'sort_order' => 1,
            ]);
        }
    }
}