<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Agenda meeting sekarang berdiri sendiri per tanggal dan programmer,
     * bukan lagi satu pertemuan untuk semua programmer tiap pekan.
     */
    public function up(): void
    {
        Schema::table('weekly_meetings', function (Blueprint $table) {
            $table->dropUnique('weekly_meetings_week_start_unique');
        });

        Schema::table('weekly_meetings', function (Blueprint $table) {
            $table->renameColumn('week_start', 'agenda_date');
            $table->dropColumn('week_end');
        });

        Schema::table('weekly_meetings', function (Blueprint $table) {
            $table->foreignId('programmer_id')
                ->nullable()
                ->after('created_by')
                ->constrained('users')
                ->nullOnDelete();

            $table->unique(['agenda_date', 'programmer_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('weekly_meetings', function (Blueprint $table) {
            $table->dropUnique(['agenda_date', 'programmer_id']);
            $table->dropConstrainedForeignId('programmer_id');
        });

        Schema::table('weekly_meetings', function (Blueprint $table) {
            $table->renameColumn('agenda_date', 'week_start');
            $table->date('week_end')->nullable()->after('week_start');
        });

        Schema::table('weekly_meetings', function (Blueprint $table) {
            $table->unique('week_start');
        });
    }
};
