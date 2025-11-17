<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_number', 'customer_id', 'cash_id', 'sale_date', 'total_cost'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function cash()
    {
        return $this->belongsTo(Cash::class);
    }

    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }
}