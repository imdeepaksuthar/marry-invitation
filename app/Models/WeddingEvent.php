<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeddingEvent extends Model
{
    protected $fillable = [
        'title',
        'event_date',
        'event_time',
        'venue_name',
        'venue_address',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
        ];
    }
}
