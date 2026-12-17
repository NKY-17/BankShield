<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fraud_settings', function (Blueprint $table) {
            $table->id();
            $table->decimal('max_transaction_limit', 15, 2)->default(50000);
            $table->integer('max_frequency_count')->default(2);
            $table->integer('frequency_time_window')->default(10);
            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fraud_settings');
    }
};