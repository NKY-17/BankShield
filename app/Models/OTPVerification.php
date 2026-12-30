<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;

class OTPVerification extends Model
{
    protected $fillable = [
        'user_id',
        'transaction_id',
        'otp_code',
        'expiry_time',
        'is_verified',
    ];

    protected function casts(): array
    {
        return [
            'expiry_time' => 'datetime',
            'is_verified' => 'boolean',
        ];
    }

    // User who owns the OTP
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Transaction requiring OTP
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }


    // Generate a six-digit OTP
    public function generateOTP(): string
    {
        return (string) random_int(100000, 999999);
    }

    // Send OTP to registered email
    public function sendOTP(string $email): bool
    {
        $otp = $this->generateOTP();

        $this->otp_code = Hash::make($otp);
        $this->expiry_time = now()->addMinutes(5);
        $this->is_verified = false;

        $this->save();

        Mail::raw(
            "Your BankShield transaction verification OTP is: {$otp}\n\nThis OTP expires in 5 minutes. Do not share it with anyone.",
            function ($message) use ($email) {
                $message->to($email)
                    ->subject('BankShield - Transaction OTP Verification');
            }
        );

        return true;
    }

    // Verify submitted OTP
    public function verifyOTP(string $code): bool
    {
        if ($this->checkExpiry()) {
            return false;
        }

        if (!Hash::check($code, $this->otp_code)) {
            return false;
        }

        $this->is_verified = true;
        $this->save();

        return true;
    }

    // Check whether OTP has expired
    public function checkExpiry(): bool
    {
        return now()->greaterThanOrEqualTo($this->expiry_time);
    }

}
