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
        Schema::create('saran_perbaikans', function (Blueprint $table) {
            $table->id();

            // Siswa yang mencatat saran ini
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Kolom mengikuti format sheet: PT, Fitur, Temuan/Issue, Saran Perbaikan
            $table->string('pt');
            $table->string('fitur');
            $table->text('temuan');
            $table->text('saran');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('saran_perbaikans');
    }
};