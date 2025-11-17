<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
class ProductImage extends Model
{
    protected $fillable = ['product_id', 'image', 'description', 'sort_order'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
