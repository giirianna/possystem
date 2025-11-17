<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfitLoss extends Model
{
    protected $fillable = [
        'cash_id',
        'order_id',
        'purchase_id',
        'date',
        'category',
        'amount',
    ];

    protected $casts = [
        'date' => 'date',
        'amount' => 'decimal:2',
    ];

    public function cash()
    {
        return $this->belongsTo(Cash::class);
    }
}