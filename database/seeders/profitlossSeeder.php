<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfitLoss extends Model
{
    protected $fillable = [
        'cash_id',
        'transaction_id',
        'order_id',
        'purchase_id',
        'date',
        'category',
        'amount',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function cash()
    {
        return $this->belongsTo(\App\Models\Cash::class);
    }
}