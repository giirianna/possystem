<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Unit;

class UnitsSeeder extends Seeder
{
    public function run(): void
    {
        Unit::create(['name' => 'Pcs']);
        Unit::create(['name' => 'Box']);
        Unit::create(['name' => 'Kg']);
        Unit::create(['name' => 'Pack']);
    }
}