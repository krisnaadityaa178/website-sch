<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_name',
        'address',
        'phone',
        'phone_alt',
        'email',
        'website',
        'whatsapp',
        'maps_embed',
        'latitude',
        'longitude',
        'social_media',
    ];

    protected $casts = [
        'social_media' => 'array',
    ];
}
