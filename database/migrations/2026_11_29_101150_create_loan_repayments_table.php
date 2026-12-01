<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_repayments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('loan_application_id')
                ->constrained('loan_applications')
                ->cascadeOnDelete();

            // Installment information
            $table->unsignedSmallInteger('installment_number');
            $table->date('due_date');

            // EMI breakdown
            $table->decimal('principal_amount', 15, 2);
            $table->decimal('interest_amount', 15, 2);
            $table->decimal('emi_amount', 15, 2);

            // Payment tracking
            $table->decimal('paid_amount', 15, 2)->default(0.00);

            $table->enum('status', [
                'pending',
                'paid',
                'overdue',
            ])->default('pending');

            $table->date('paid_at')->nullable();

            $table->timestamps();

            $table->unique([
                'loan_application_id',
                'installment_number',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_repayments');
    }
};
