<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BranchAtm extends Model
{
    protected $fillable = [
        'code',
        'name',
        'type',
        'address',
        'city',
        'latitude',
        'longitude',
        'phone',
        'opening_hours',
        'is_24_hours',
        'status',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'is_24_hours' => 'boolean',
        ];
    }
}
