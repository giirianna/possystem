<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\Cash;
use App\Models\Product;
use App\Models\PurchaseItem; // Tambahkan ini

class PurchasesSeeder extends Seeder
{
    public function run(): void
    {
        $supplier = Supplier::first();
        $cash = Cash::first();

        if (!$supplier || !$cash) {
            $supplier = Supplier::create([
                'name' => 'Supplier Utama',
                'email' => 'supplier@example.com',
                'phone' => '081234567890',
                'address' => 'Jl. Industri No. 1',
            ]);
            $cash = Cash::first() ?? Cash::create([
                'name' => 'Kas Utama',
                'amount' => 1000000,
            ]);
        }

        $purchase = Purchase::create([
            'purchase_date' => now()->toDateString(),
            'supplier_id' => $supplier->id,
            'cash_id' => $cash->id,
            'purchase_number' => 'PUR' . now()->format('ymd') . rand(100, 999),
            'total_cost' => 0,
        ]);

        $products = Product::take(2)->get();
        $total = 0;
        foreach ($products as $product) {
            // ✅ GUNAKAN RELASI YANG BENAR
            $productUnit = $product->productUnits()->where('is_base', true)->first();
            $price = $productUnit?->purchase_price ?? 5000;
            $qty = rand(5, 20);
            $itemTotal = $qty * $price;
            $total += $itemTotal;

            PurchaseItem::create([
                'purchase_id' => $purchase->id,
                'product_id' => $product->id,
                'quantity' => $qty,
                'purchase_price' => $price,
                'total_price' => $itemTotal,
            ]);
        }

        $purchase->update(['total_cost' => $total]);
    }
}