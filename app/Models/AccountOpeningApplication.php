<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use
Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccountOpeningApplication extends Model
{
    protected $fillable = [
        'application_number',
        'first_name',
        'last_name',
        'email',
        'phone',
        'date_of_birth',
        'gender',
        'address',
        'city',
        'occupation',
        'account_type',
        'nid_number',
        'nid_front_path',
        'nid_back_path',
        'status',
        'kyc_status',
        'verification_notes',
        'rejection_reason',
        'reviewed_by',
        'reviewed_at',
        'customer_id',
        'account_id',
        'meeting_link',
        'meeting_scheduled_at',
        'tracking_token',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'reviewed_at' => 'datetime',
            'meeting_scheduled_at' =>
'datetime',
'nid_number' => 'encrypted',
        ];
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class,
'reviewed_by');
    }

    public function customer(): BelongsTo
    {
        return
$this->belongsTo(Customer::class);
    }

    public function account(): BelongsTo
    {
        return
$this->belongsTo(Account::class);
    }
}
