<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('testings', function (Blueprint $table) {
            $table->string('modul')->after('perusahaan');
            $table->string('severity')->after('laporan_testing');
            $table->string('priority')->after('severity');
        });
    }

    public function down(): void
    {
        Schema::table('testings', function (Blueprint $table) {
            $table->dropColumn([
                'modul',
                'severity',
                'priority',
            ]);
        });
    }
};