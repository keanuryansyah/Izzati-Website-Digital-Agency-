<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanySetting extends Model
{
    protected $fillable = [
        'emails',
        'whatsapps',
        'instagrams',
        'youtubes',
        'tiktoks',
        'addresses'
    ];

    protected $casts = [
        'emails' => 'array',
        'whatsapps' => 'array',
        'instagrams' => 'array',
        'youtubes' => 'array',
        'tiktoks' => 'array',
        'addresses' => 'array',
    ];
}
