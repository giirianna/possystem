<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaction;
use App\Models\Cash;
use App\Models\TransactionCategory;

class TransactionsSeeder extends Seeder
{
    public function run(): void
    {
        $cash = Cash::first();
        $category = TransactionCategory::where('parent_type', 'income')->first();

        if (!$cash || !$category) {
            // Jika belum ada data, buat dulu (opsional, tapi aman)
            $cash = Cash::create(['name' => 'Kas Utama', 'amount' => 1000000]);
            $category = TransactionCategory::create([
                'name' => 'Pendapatan',
                'parent_type' => 'income'
            ]);
        }

        Transaction::create([
            'date' => now()->toDateString(), // ✅ Isi dengan tanggal hari ini
            'cash_id' => $cash->id,
            'transaction_category_id' => $category->id,
            'name' => 'Transaksi Pendapatan', // ✅ Wajib diisi juga!
            'amount' => rand(100000, 500000),
            'description' => 'Contoh transaksi pendapatan',
        ]);
    }
}