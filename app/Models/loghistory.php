<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogHistory extends Model
{
    protected $fillable = [
        'table_name',
        'entity_id',
        'action',
        'user',
        'old_data',
        'new_data',
        'timestamp',
    ];

    protected $casts = [
        'timestamp' => 'datetime',
        'old_data' => 'array',
        'new_data' => 'array',
    ];
}