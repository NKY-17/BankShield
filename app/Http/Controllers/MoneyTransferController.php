<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

use App\Models\Account;
use App\Models\Transaction;
use App\Models\OTPVerification;
use App\Models\Receipt;

class MoneyTransferController extends Controller
{
    // Show money transfer form
    public function showTransferForm()
    {
        $customer = Auth::user()->customer;

        abort_unless($customer, 403);

        $accounts = Account::where('customer_id', $customer->id)
            ->where('status', 'active')
            ->get();

        return view('money-transfers.create', compact('accounts'));
    }

    // Initiate money transfer
    public function initiateTransfer(Request $request)
    {
        $request->validate([
            'sender_account_id' => 'required|exists:accounts,id',
            'receiver_account_number' => 'required|exists:accounts,account_number',
            'amount' => 'required|numeric|min:1',
        ]);

        $customer = Auth::user()->customer;

        abort_unless($customer, 403);

        $amount = (float) $request->amount;

        $transaction = DB::transaction(function () use (
            $request,
            $customer,
            $amount
        ) {
            $sender = Account::where('id', $request->sender_account_id)
                ->where('customer_id', $customer->id)
                ->where('status', 'active')
                ->lockForUpdate()
                ->firstOrFail();

            $receiver = Account::where(
                'account_number',
                $request->receiver_account_number
            )
                ->where('status', 'active')
                ->firstOrFail();

            if ($sender->id === $receiver->id) {
                throw ValidationException::withMessages([
                    'receiver_account_number' => 'You cannot transfer money to your own account.',
                ]);
            }

            if ($sender->balance < $amount) {
                throw ValidationException::withMessages([
                    'amount' => 'Insufficient account balance.',
                ]);
            }

            $otpRequired = $amount >= config('money_transfer.otp_threshold');

            return Transaction::create([
                'sender_account_id' => $sender->id,
                'receiver_account_id' => $receiver->id,
                'amount' => $amount,
                'transaction_type' => 'money_transfer',
                'status' => $otpRequired ? 'pending_otp' : 'pending',
                'transaction_date' => now(),
                'reference_number' => 'BS' . Str::random(12),
            ]);
        });

        // Generate and send OTP for large transfers
        if ($transaction->status === 'pending_otp') {

            $otpVerification = OTPVerification::create([
                'user_id' => Auth::id(),
                'transaction_id' => $transaction->id,
                'otp_code' => '000000',
                'expiry_time' => now()->addMinutes(5),
                'is_verified' => false,
            ]);

            $otpVerification->sendOTP(Auth::user()->email);

            return redirect()->route('money-transfer.create')
                ->with('success', 'OTP has been sent to your registered email.')
                ->with('otp_transaction_id', $transaction->id);
        }

        return redirect()->route('money-transfer.create')
            ->with('success', 'Transfer initiated successfully. Continue to complete your transfer.')
            ->with('pending_transaction_id', $transaction->id);
    }

    // Verify OTP
    public function verifyOTP(Request $request)
    {
        $request->validate([
            'transaction_id' => 'required|exists:transactions,id',
            'otp_code' => 'required|digits:6',
        ]);

        $otpVerification = OTPVerification::where(
            'transaction_id',
            $request->transaction_id
        )
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $transaction = Transaction::where('id', $request->transaction_id)
            ->where('status', 'pending_otp')
            ->firstOrFail();

        if ($otpVerification->is_verified) {
            throw ValidationException::withMessages([
                'otp_code' => 'This OTP has already been used.',
            ]);
        }

        if (!$otpVerification->verifyOTP($request->otp_code)) {
            throw ValidationException::withMessages([
                'otp_code' => 'Invalid or expired OTP.',
            ]);
        }

        return redirect()->route('money-transfer.create')
            ->with('success', 'OTP verified successfully. You can now complete your transfer.')
            ->with('verified_transaction_id', $transaction->id);
    }

    // Complete money transfer
    public function completeTransfer(Request $request)
    {
        $request->validate([
            'transaction_id' => 'required|exists:transactions,id',
        ]);

        $customer = Auth::user()->customer;

        abort_unless($customer, 403);

        DB::transaction(function () use ($request, $customer) {

            $transaction = Transaction::where('id', $request->transaction_id)
                ->whereIn('status', ['pending', 'pending_otp'])
                ->whereHas('senderAccount', function ($query) use ($customer) {
                    $query->where('customer_id', $customer->id);
                })
                ->lockForUpdate()
                ->firstOrFail();

            // Check OTP for large transfers
            $otpRequired = $transaction->amount >= config('money_transfer.otp_threshold');

            if ($otpRequired) {

                $otp = OTPVerification::where('transaction_id', $transaction->id)
                    ->where('user_id', Auth::id())
                    ->first();

                if (!$otp || !$otp->is_verified || $otp->checkExpiry()) {
                    throw ValidationException::withMessages([
                        'transaction_id' => 'OTP verification is required or has expired.',
                    ]);
                }
            }

            // Lock both accounts in consistent order
            $accounts = Account::whereIn('id', [
                $transaction->sender_account_id,
                $transaction->receiver_account_id,
            ])
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $sender = $accounts->firstWhere(
                'id',
                $transaction->sender_account_id
            );

            $receiver = $accounts->firstWhere(
                'id',
                $transaction->receiver_account_id
            );

            if (
                !$sender ||
                !$receiver ||
                $sender->status !== 'active' ||
                $receiver->status !== 'active'
            ) {
                throw ValidationException::withMessages([
                    'transaction_id' => 'Sender or receiver account is unavailable.',
                ]);
            }

            if ($sender->balance < $transaction->amount) {
                throw ValidationException::withMessages([
                    'transaction_id' => 'Insufficient account balance.',
                ]);
            }

            // Update account balances
            $sender->decrement('balance', $transaction->amount);
            $receiver->increment('balance', $transaction->amount);

            // Mark transaction completed
            $transaction->update([
                'status' => 'completed',
            ]);

            // Generate receipt
            $receipt = new Receipt();

            $receipt->transaction_id = $transaction->id;
            $receipt->setRelation('transaction', $transaction);

            if (!$receipt->generateReceipt()) {
                throw new \RuntimeException('Receipt generation failed.');
            }
        });

        // Find generated receipt after transaction commits
        $receipt = Receipt::where(
            'transaction_id',
            $request->transaction_id
        )->firstOrFail();

        return redirect()->route('money-transfer.create')
            ->with('success', 'Money transfer completed successfully.')
            ->with('receipt_id', $receipt->id);
    }
}
