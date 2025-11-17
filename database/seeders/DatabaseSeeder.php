<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Jalankan seeder dalam urutan yang benar
        $this->call([
            // Master Data
            unitsSeeder::class,
            transactioncategoriesSeeder::class,
            customercategoriesSeeder::class,
            profilesSeeder::class,
            socialmediasSeeder::class,

            // Users
            usersSeeder::class,

            // Produk & Kategori
            categoriesSeeder::class,
            productsSeeder::class,
            productimagesSeeder::class,
            productunitsSeeder::class,

            // Pelanggan & Supplier
            customersSeeder::class,
            suppliersSeeder::class,

            // Kas & Transaksi
            cashSeeder::class,
            transactionsSeeder::class,

            // Penjualan & Pembelian
            ordersSeeder::class,
            purchasesSeeder::class,

            // Penyesuaian Stok
            adjustmentsSeeder::class,
            stockopnameSeeder::class,

            // Laporan & Log
            profitlossSeeder::class,
            loghistoriesSeeder::class,
        ]);
    }
}