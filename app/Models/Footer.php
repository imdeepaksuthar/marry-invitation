<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Footer extends Model
{
    protected $fillable = [
        'couple_names',
        'event_date',
        'city',
        'message',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
        ];
    }
}
