<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Receipt extends Model
{
    protected $fillable = [
        'transaction_id',
        'receipt_number',
        'amount',
        'payment_method',
        'generated_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'generated_at' => 'datetime',
        ];
    }

    // Transaction associated with this receipt
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    // Get receipt details
    public function getReceiptDetails(): Receipt
    {
        return $this;
    }


    // Generate transaction receipt
    public function generateReceipt(): bool
    {
        if (!$this->transaction ||
            $this->transaction->status !== 'completed') {
            return false;
        }

        $this->receipt_number = 'RCP' . strtoupper(Str::random(12));
        $this->amount = $this->transaction->amount;
        $this->payment_method = 'BankShield Account Transfer';
        $this->generated_at = now();

        return $this->save();
    }

    // Download transaction receipt
public function downloadReceipt()
{
    $content = "BANKSHIELD - TRANSACTION RECEIPT\n";
    $content .= "--------------------------------\n";
    $content .= "Receipt Number: " . $this->receipt_number . "\n";
    $content .= "Transaction ID: " . $this->transaction_id . "\n";
    $content .= "Amount: " . number_format((float) $this->amount, 2) . "\n";
    $content .= "Payment Method: " . $this->payment_method . "\n";
    $content .= "Generated At: " . $this->generated_at . "\n";
    $content .= "Status: Completed\n";

    return response()->streamDownload(
        function () use ($content) {
            echo $content;
        },
        $this->receipt_number . '.txt',
        ['Content-Type' => 'text/plain']
    );
}

}
