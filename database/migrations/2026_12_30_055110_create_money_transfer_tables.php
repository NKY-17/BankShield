
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Transaction table
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sender_account_id')
                ->constrained('accounts')
                ->restrictOnDelete();

            $table->foreignId('receiver_account_id')
                ->constrained('accounts')
                ->restrictOnDelete();

            $table->decimal('amount', 15, 2);

            $table->string('transaction_type');
            $table->string('status');

            $table->dateTime('transaction_date');

            $table->string('reference_number')->unique();

            $table->timestamps();
        });

        // OTP Verification table
        Schema::create('otp_verifications', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('transaction_id')
                ->constrained('transactions')
                ->cascadeOnDelete();

            $table->string('otp_code');

            $table->dateTime('expiry_time');

            $table->boolean('is_verified')->default(false);

            $table->timestamps();
        });

        // Receipt table
        Schema::create('receipts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('transaction_id')
                ->unique()
                ->constrained('transactions')
                ->cascadeOnDelete();

            $table->string('receipt_number')->unique();

            $table->decimal('amount', 15, 2);

            $table->string('payment_method');

            $table->dateTime('generated_at');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('receipts');
        Schema::dropIfExists('otp_verifications');
        Schema::dropIfExists('transactions');
    }
};
