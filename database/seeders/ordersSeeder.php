<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Cash;
use App\Models\Product;
use App\Models\OrderItem; // Tambahkan ini

class OrdersSeeder extends Seeder
{
    public function run(): void
    {
        $customer = Customer::first();
        $cash = Cash::first();

        if (!$customer || !$cash) {
            $customer = Customer::create([
                'name' => 'Pelanggan Umum',
                'email' => 'pelanggan@example.com',
                'phone' => '081234567890',
            ]);
            $cash = Cash::create([
                'name' => 'Kas Utama',
                'amount' => 1000000,
            ]);
        }

        $order = Order::create([
            'order_date' => now()->toDateString(),
            'customer_id' => $customer->id,
            'cash_id' => $cash->id,
            'order_number' => 'ORD' . now()->format('ymd') . rand(100, 999),
            'total_cost' => 0,
        ]);

        $products = Product::take(2)->get();
        $total = 0;
        foreach ($products as $product) {
            // ✅ GUNAKAN RELASI YANG BENAR
            $productUnit = $product->productUnits()->where('is_base', true)->first();
            $price = $productUnit?->price_before_discount ?? 10000;
            $qty = rand(1, 5);
            $itemTotal = $qty * $price;
            $total += $itemTotal;

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $qty,
                'order_price' => $price,
                'total_price' => $itemTotal,
            ]);
        }

        $order->update(['total_cost' => $total]);
    }
}