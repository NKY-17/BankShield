<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_applications', function (Blueprint $table) {
            $table->id();

            // Customer and bank account
            $table->foreignId('customer_id')
                ->constrained('customers')
                ->restrictOnDelete();

            $table->foreignId('account_id')
                ->constrained('accounts')
                ->restrictOnDelete();

            // Application identification
            $table->string('application_number')->unique();

            // Loan information
            $table->string('loan_type');
            $table->decimal('requested_amount', 15, 2);
            $table->unsignedSmallInteger('duration_months');
            $table->text('purpose');

            // Application status
            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
            ])->default('pending');

            // Approval information
            $table->decimal('approved_amount', 15, 2)->nullable();
            $table->decimal('annual_interest_rate', 5, 2)->nullable();

            // Staff review information
            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('reviewed_at')->nullable();
            $table->text('rejection_reason')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_applications');
    }
};
