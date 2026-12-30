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
            // Google Meet scheduling

$table->string('meeting_link')->nullable();

$table->timestamp('meeting_scheduled_at')->nullable();

            // Secure application tracking
            $table->string('tracking_token',
64)->nullable()->unique();

            // No recorded video is required
//for live Google Meet KYC

$table->dropColumn('kyc_video_path');
        });
    }

    public function down(): void
    {

Schema::table('account_opening_applications',
function (Blueprint $table) {

$table->string('kyc_video_path')->nullable();

$table->dropUnique(['tracking_token']);

$table->dropColumn('tracking_token');
            $table->dropColumn(['meeting_link',
'meeting_scheduled_at']);
        });
    }
};
