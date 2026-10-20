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
        Schema::create('weekly_meeting_order', function (Blueprint $table) {
            $table->id();

            $table->foreignId('weekly_meeting_id')
                ->constrained('weekly_meetings')
                ->cascadeOnDelete();

            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            // terjadwal -> dibahas
            $table->string('status')->default('terjadwal');

            $table->timestamps();

            $table->unique(['weekly_meeting_id', 'order_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('weekly_meeting_order');
    }
};
