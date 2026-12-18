
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BillPayment extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'biller_id',
        'account_number',
        'amount',
        'billing_month',
        'status',
        'payment_date',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'datetime',
    ];

    // Get the customer who made the payment
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Get the biller associated with this payment
    public function biller(): BelongsTo
    {
        return $this->belongsTo(Biller::class);
    }

    // Validate bill information
    public function validateBill(): bool
    {
        return $this->amount > 0
            && !empty($this->account_number)
            && !empty($this->billing_month)
            && $this->biller !== null
            && $this->biller->is_active;
    }

    // Calculate bill amount
    public function calculateBillAmount(): float
    {
        return (float) $this->amount;
    }

    // Pay bill
    public function payBill(): bool
    {
        return $this->validateBill();
    }

    // Update payment status
    public function updatePaymentStatus(): bool
    {
        return $this->save();
    }
}
