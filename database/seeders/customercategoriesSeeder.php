<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CustomerCategory;

class CustomerCategoriesSeeder extends Seeder
{
    public function run(): void
    {
        CustomerCategory::create(['name' => 'Umum']);
        CustomerCategory::create(['name' => 'Reseller']);
        CustomerCategory::create(['name' => 'VIP']);
    }
}