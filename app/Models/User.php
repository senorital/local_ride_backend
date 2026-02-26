<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    protected $fillable = [
        'name',
        'latitude',
        'longitude',
        'is_available',
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'latitude' => 'float',
        'longitude' => 'float',
    ];
}