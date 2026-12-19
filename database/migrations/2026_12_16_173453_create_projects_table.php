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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();

            $table->string('no_project')->unique();
            $table->string('nama_project');

            // pt_lama: terikat pada PT terdaftar. klien_baru: nama calon klien di notes.
            $table->string('kategori_pt')->default('pt_lama');

            $table->foreignId('testing_company_id')
                ->nullable()
                ->constrained('testing_companies')
                ->nullOnDelete();

            $table->date('tanggal_start');
            $table->date('deadline');
            $table->text('notes')->nullable();

            // terbuka / tertutup
            $table->string('status')->default('terbuka');
            $table->timestamp('closed_at')->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['kategori_pt', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
