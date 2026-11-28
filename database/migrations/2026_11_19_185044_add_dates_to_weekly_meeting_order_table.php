<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('weekly_meeting_order', function (Blueprint $table) {
            $table->date('start_date')->nullable()->after('status');
            $table->date('target_end')->nullable()->after('start_date');
            $table->date('actual_end')->nullable()->after('target_end');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('weekly_meeting_order', function (Blueprint $table) {
            $table->dropColumn(['start_date', 'target_end', 'actual_end']);
        });
    }
};
