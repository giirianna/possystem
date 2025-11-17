<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cash;

class CashSeeder extends Seeder
{
    public function run(): void
    {

        Cash::create(['name' => 'Kas Utama', 'amount' => 1000000]);
        Cash::create(['name' => 'Kas Cabang', 'amount' => 5000000]);
    }
}