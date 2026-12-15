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
        Schema::create('order_histories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            // Pengguna yang melakukan perubahan. Null berarti sistem / proses otomatis.
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Jenis perubahan: created, status, weekly_status, programmer, deadline, detail.
            $table->string('type');

            // Kolom yang berubah, null untuk aktivitas yang tidak terikat satu kolom.
            $table->string('field')->nullable();

            // Nilai lama dan baru dalam bentuk yang sudah siap dibaca.
            $table->text('old_value')->nullable();
            $table->text('new_value')->nullable();

            $table->text('description')->nullable();

            $table->timestamps();

            $table->index(['order_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_histories');
    }
};
