<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'order_date',
        'customer_id',
        'cash_id',
        'total_cost_before',
        'percent_discount',
        'amount_discount',
        'input_payment',
        'return_payment',
        'total_cost',
        'status',
        'type_payment',
    ];

    protected $casts = [
        'order_date' => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo(\App\Models\Customer::class);
    }

    public function cash()
    {
        return $this->belongsTo(\App\Models\Cash::class);
    }
}