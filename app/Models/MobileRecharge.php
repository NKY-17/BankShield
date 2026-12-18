
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MobileRecharge extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'mobile_number',
        'operator',
        'amount',
        'status',
        'recharge_date',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'recharge_date' => 'datetime',
    ];

    // Get the customer who made the recharge
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Validate mobile number
    public function validateMobileNumber(): bool
    {
        return preg_match('/^01[3-9][0-9]{8}$/', $this->mobile_number) === 1;
    }

    // Select mobile operator
    public function selectOperator(): string
    {
        return $this->operator;
    }

    // Process recharge
    public function processRecharge(): bool
    {
        return $this->validateMobileNumber()
            && $this->amount > 0
            && !empty($this->operator);
    }

    // Update recharge status
    public function updateRechargeStatus(): bool
    {
        return $this->save();
    }
}
