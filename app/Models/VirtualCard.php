<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VirtualCard extends Model
{
    protected $fillable = [
        'user_id',
        'card_number',
        'daily_limit',
        'is_frozen'
    ];

    protected $casts = [
        'daily_limit' => 'decimal:2',
        'is_frozen' => 'boolean'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}