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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->string('no_order')->unique();

            // Temuan asal order. Satu temuan hanya boleh menjadi satu order.
            $table->foreignId('testing_id')
                ->nullable()
                ->unique()
                ->constrained('testings')
                ->nullOnDelete();

            $table->foreignId('testing_company_id')
                ->constrained('testing_companies')
                ->cascadeOnDelete();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('assigned_programmer_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('modul');
            $table->string('feature');
            $table->text('laporan_testing');
            $table->string('level');
            $table->string('priority');

            // ongoing -> dev -> live -> done
            $table->string('status')->default('ongoing');

            // Status keikutsertaan order pada weekly meeting.
            $table->string('weekly_meeting_status')
                ->default('belum_dijadwalkan');

            $table->date('deadline')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('finished_at')->nullable();

            $table->timestamps();

            $table->index(['assigned_programmer_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
