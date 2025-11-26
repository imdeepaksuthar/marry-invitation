<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Couple extends Model
{
    protected $fillable = [
        'name',
        'role_title',
        'image',
        'description',
    ];
}
