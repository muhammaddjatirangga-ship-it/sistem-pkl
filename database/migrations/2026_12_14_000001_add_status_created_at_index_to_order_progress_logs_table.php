<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Modul Aktivitas Push menyaring log berdasarkan status dan rentang
     * tanggal, jadi kedua kolom itu diberi index supaya tidak membaca
     * seluruh tabel.
     */
    public function up(): void
    {
        Schema::table('order_progress_logs', function (Blueprint $table) {
            $table->index(['status', 'created_at'], 'order_progress_logs_status_created_at_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_progress_logs', function (Blueprint $table) {
            $table->dropIndex('order_progress_logs_status_created_at_index');
        });
    }
};
