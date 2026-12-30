<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('account_opening_applications', function (Blueprint $table) {
            $table->id();

            // Applicant information
            $table->string('application_number')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('password');
            $table->string('phone');
            $table->date('date_of_birth');
            $table->string('gender')->nullable();
            $table->text('address');
            $table->string('city');
            $table->string('occupation')->nullable();

            // Requested bank account
            $table->enum('account_type', ['savings', 'current']);

            // Identity verification documents
            $table->string('nid_number');
            $table->string('nid_front_path');
            $table->string('nid_back_path');
            $table->string('kyc_video_path');

            // Application and KYC review
            $table->enum('status', [
                'pending',
                'under_review',
                'approved',
                'rejected'
            ])->default('pending');

            $table->enum('kyc_status', [
                'pending',
                'verified',
                'failed'
            ])->default('pending');

            $table->text('verification_notes')->nullable();
            $table->text('rejection_reason')->nullable();

            // Staff review information
            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('reviewed_at')->nullable();

            // Created customer and account after approval
            $table->foreignId('customer_id')
                ->nullable()
                ->constrained('customers')
                ->nullOnDelete();

            $table->foreignId('account_id')
                ->nullable()
                ->constrained('accounts')
                ->nullOnDelete();

            $table->timestamps();

            $table->index('status');
            $table->index('email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('account_opening_applications');
    }
};
