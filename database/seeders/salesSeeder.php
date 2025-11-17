<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sale;
use App\Models\Customer;
use App\Models\Cash;
use App\Models\Product;

class SalesSeeder extends Seeder
{
    public function run(): void
    {
        $customer = Customer::first() ?? Customer::create([
            'name' => 'Pelanggan Umum',
            'email' => 'umum@example.com',
            'phone' => '081234567890',
        ]);

        $cash = Cash::first() ?? Cash::create([
            'name' => 'Kas Utama',
            'amount' => 1000000,
        ]);

        Sale::factory()->count(5)->create([
            'customer_id' => $customer->id,
            'cash_id' => $cash->id,
            'total_cost' => fn() => rand(50000, 500000) / 100 * 100, // Pastikan desimal
        ]);
    }
}