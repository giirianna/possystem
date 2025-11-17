<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
class Unit extends Model
{
    protected $fillable = ['name'];

    // One-to-Many: Unit -> Product Units
    public function productUnits()
    {
        return $this->hasMany(ProductUnit::class);
    }
}
