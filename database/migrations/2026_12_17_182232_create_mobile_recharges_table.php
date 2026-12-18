
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mobile_recharges', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('mobile_number');
            $table->string('operator');
            $table->decimal('amount', 15, 2);
            $table->string('status')->default('pending');
            $table->dateTime('recharge_date')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mobile_recharges');
    }
};
