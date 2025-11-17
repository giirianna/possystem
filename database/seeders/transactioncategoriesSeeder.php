<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TransactionCategory;

class TransactionCategoriesSeeder extends Seeder
{
    public function run()
    {
        TransactionCategory::insert([
            ['name' => 'Pendapatan Penjualan', 'parent_type' => 'in', 'description' => 'Pendapatan dari penjualan produk'],
            ['name' => 'Pendapatan Lainnya', 'parent_type' => 'in', 'description' => 'Pendapatan non-penjualan'],
            ['name' => 'Pembelian Barang', 'parent_type' => 'out', 'description' => 'Biaya pembelian stok'],
            ['name' => 'Biaya Operasional', 'parent_type' => 'out', 'description' => 'Listrik, internet, gaji, dll'],
        ]);
    }
}