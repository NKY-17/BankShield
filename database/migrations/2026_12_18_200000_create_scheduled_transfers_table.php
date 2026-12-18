<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scheduled_transfers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('receiver_id')
                ->constrained('saved_receivers')
                ->restrictOnDelete();

            $table->decimal('amount', 15, 2);
            $table->date('scheduled_date');
            $table->enum('frequency', ['ONCE', 'MONTHLY'])->default('ONCE');
            $table->enum('status', ['ACTIVE', 'PAUSED', 'COMPLETED', 'CANCELLED'])
                ->default('ACTIVE');
            $table->date('next_execution_date')->nullable();

            $table->timestamps();

            $table->index(['status', 'next_execution_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scheduled_transfers');
    }
};
