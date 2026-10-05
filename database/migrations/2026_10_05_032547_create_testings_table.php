<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('testings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('testing_company_id')
                ->constrained('testing_companies')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('perusahaan');
            $table->string('feature');
            $table->text('laporan_testing');

            $table->enum('status', ['Berhasil', 'Gagal']);

            $table->string('bukti')->nullable();

            $table->string('tester_name');

            $table->date('date_found');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testings');
    }
};