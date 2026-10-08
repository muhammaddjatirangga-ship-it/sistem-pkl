<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('catatan_pembimbing', function (Blueprint $table) {
            $table->id();

            $table->foreignId('laporan_id')
                ->constrained('laporans')
                ->cascadeOnDelete();

            $table->foreignId('pembimbing_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->text('catatan')->nullable();

            $table->timestamps();

            $table->unique([
                'laporan_id',
                'pembimbing_id'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catatan_pembimbing');
    }
};