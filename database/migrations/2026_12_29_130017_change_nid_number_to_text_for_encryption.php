<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

Schema::table('account_opening_applications',
function (Blueprint $table) {

$table->text('nid_number')->change();
        });
    }

    public function down(): void
    {
        // Keep this column as TEXT to avoid
// truncating encrypted NID values.
    }
};
