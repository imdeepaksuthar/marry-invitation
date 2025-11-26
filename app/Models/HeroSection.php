<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroSection extends Model
{
    protected $fillable = [
        'couple_names',
        'wedding_date',
        'banner_image',
    ];

    protected function casts(): array
    {
        return [
            'wedding_date' => 'date',
        ];
    }
}
