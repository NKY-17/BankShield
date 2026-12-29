<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class ScheduledTransfer extends Model
{
    protected $fillable = [
        'user_id',
        'receiver_id',
        'amount',
        'scheduled_date',
        'frequency',
        'status',
        'next_execution_date',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'scheduled_date' => 'date',
            'next_execution_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(SavedReceiver::class, 'receiver_id');
    }

    // Calculate the next monthly execution date from the previous due date.
    public function calculateNextExecutionDate()
    {
        return $this->next_execution_date->copy()->addMonthNoOverflow();
    }

    // Demo execution: debit the customer's first active account and update this schedule.
    // The project has no external-bank settlement/transfer table, so this does not
    // credit an external bank account.
    public function executeTransfer(): bool
    {
        return DB::transaction(function () {
            $schedule = self::whereKey($this->id)->lockForUpdate()->first();

            if (
                !$schedule ||
                $schedule->status !== 'ACTIVE' ||
                $schedule->next_execution_date->isFuture()
            ) {
                return false;
            }

            $customer = $schedule->user->customer;

            if (!$customer) {
                return false;
            }

            $account = $customer->accounts()
                ->where('status', 'active')
                ->orderBy('id')
                ->lockForUpdate()
                ->first();

            if (!$account || (float) $account->balance < (float) $schedule->amount) {
                return false;
            }

            $account->decrement('balance', $schedule->amount);

            if ($schedule->frequency === 'ONCE') {
                $schedule->update(['status' => 'COMPLETED']);
            } else {
                $schedule->update([
                    'next_execution_date' => $schedule->calculateNextExecutionDate(),
                ]);
            }

            $this->refresh();

            return true;
        });
    }
}
