<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LogHistory;

class LogHistoriesSeeder extends Seeder
{
    public function run(): void
    {
        LogHistory::create([
            'table_name' => 'users',
            'entity_id' => 1,
            'action' => 'create',
            'user' => 'Admin Utama',
            'old_data' => null,
            'new_data' => '{"id":1,"name":"Admin Utama","username":"admin"}',
            'timestamp' => now(), // ✅ WAJIB diisi!
        ]);
    }
}