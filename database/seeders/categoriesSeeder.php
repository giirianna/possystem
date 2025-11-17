<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategoriesSeeder extends Seeder
{
    public function run(): void
    {
        Category::create(['name' => 'Makanan', 'slug' => 'makanan']);
        Category::create(['name' => 'Minuman', 'slug' => 'minuman']);
        Category::create(['name' => 'Elektronik', 'slug' => 'elektronik']);
    }
}