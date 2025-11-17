<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SocialMedia extends Model
{
    use HasFactory;

    // Kolom yang bisa diisi massal
    protected $fillable = [
        'profile_id',
        'name',
        'description',
        'link',
        'image',
    ];

    // Relasi: SocialMedia belongs to Profile
    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }
}