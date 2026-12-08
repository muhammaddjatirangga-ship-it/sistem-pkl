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
        Schema::create('order_assignments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            // Programmer yang ditugaskan. Null berarti order dilepas dari programmer.
            $table->foreignId('programmer_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Programmer sebelumnya, supaya riwayat pindah programmer jelas.
            $table->foreignId('previous_programmer_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // PM yang melakukan penugasan / perubahan.
            $table->foreignId('assigned_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['order_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_assignments');
    }
};
