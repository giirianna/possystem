<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'profile_name',
        'alias',
        'identity_number',
        'address',
        'phone_number',
        'whatsapp_number',
        'email',
        'website',
        'description_1',
        'description_2',
        'description_3',
        'logo',
        'logo_dark',
        'favicon',
        'banner',
        'login_background',
        'theme',
        'theme_color',
        'boxed_layout',
        'sidebar_type',
        'card_border',
        'direction',
        'embed_youtube',
        'embed_map',
        'keyword',
        'keyword_description',
    ];

    public static function firstOrCreateDefault()
    {
        return self::first() ?? self::create([
            'profile_name' => 'CV. Cahaya Abadi',
            'alias' => 'CA',
            'address' => 'Jl. Merdeka No. 123, Kota Bandung',
            'phone_number' => '(022) 12345678',
            'whatsapp_number' => '+62 812-3456-7890',
            'email' => 'info@cahayaabadi.com',
            'website' => 'www.cahayaabadi.com',
        ]);
    }
}