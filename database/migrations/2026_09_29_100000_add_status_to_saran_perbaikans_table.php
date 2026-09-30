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
        Schema::table('saran_perbaikans', function (Blueprint $table) {

            // Status: menunggu_review (default) -> disetujui / perlu_revisi
            $table->enum('status', ['menunggu_review', 'disetujui', 'perlu_revisi'])
                ->default('menunggu_review')
                ->after('saran');

            // Catatan dari pembimbing, wajib diisi kalau status = perlu_revisi
            $table->text('catatan_revisi')->nullable()->after('status');

            // Siapa pembimbing yang mereview, dan kapan
            $table->foreignId('reviewed_by')
                ->nullable()
                ->after('catatan_revisi')
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('reviewed_at')->nullable()->after('reviewed_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('saran_perbaikans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('reviewed_by');
            $table->dropColumn(['status', 'catatan_revisi', 'reviewed_at']);
        });
    }
};