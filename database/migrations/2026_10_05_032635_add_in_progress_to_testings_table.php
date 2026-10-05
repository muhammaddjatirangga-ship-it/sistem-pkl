<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('testings', function (Blueprint $table) {

            if (!Schema::hasColumn('testings', 'severity')) {
                $table->enum('severity', [
                    'Low',
                    'Medium',
                    'High',
                    'Critical'
                ])->after('laporan_testing');
            }

            if (!Schema::hasColumn('testings', 'priority')) {
                $table->enum('priority', [
                    'Low',
                    'Medium',
                    'High'
                ])->after('severity');
            }

            if (!Schema::hasColumn('testings', 'in_progress')) {
                $table->enum('in_progress', [
                    'Open',
                    'In Progress',
                    'Fixed',
                    'Closed'
                ])->after('priority');
            }

        });
    }

    public function down(): void
    {
        Schema::table('testings', function (Blueprint $table) {

            if (Schema::hasColumn('testings', 'in_progress')) {
                $table->dropColumn('in_progress');
            }

            if (Schema::hasColumn('testings', 'priority')) {
                $table->dropColumn('priority');
            }

            if (Schema::hasColumn('testings', 'severity')) {
                $table->dropColumn('severity');
            }

        });
    }
};