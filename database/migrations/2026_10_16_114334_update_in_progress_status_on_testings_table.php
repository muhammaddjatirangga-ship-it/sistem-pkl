
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Ubah sementara menjadi VARCHAR agar status baru bisa disimpan.
        Schema::table('testings', function (Blueprint $table) {
            $table->string('in_progress', 50)
                ->default('Ongoing')
                ->change();
        });

        // Sesuaikan status lama.
        DB::table('testings')
            ->where('in_progress', 'Open')
            ->update(['in_progress' => 'Ongoing']);

        DB::table('testings')
            ->where('in_progress', 'In Progress')
            ->update(['in_progress' => 'Ongoing']);

        DB::table('testings')
            ->where('in_progress', 'Fixed')
            ->update(['in_progress' => 'Done']);

        DB::table('testings')
            ->where('in_progress', 'Closed')
            ->update(['in_progress' => 'Done']);

        // Ubah kembali menjadi ENUM dengan pilihan status baru.
        Schema::table('testings', function (Blueprint $table) {
            $table->enum('in_progress', [
                'Ongoing',
                'Update to Dev',
                'Update to Live',
                'Done',
            ])->default('Ongoing')->change();
        });
    }

    public function down(): void
    {
        // Jadikan VARCHAR dahulu supaya status baru dapat dipetakan.
        Schema::table('testings', function (Blueprint $table) {
            $table->string('in_progress', 50)
                ->default('Open')
                ->change();
        });

        DB::table('testings')
            ->whereIn('in_progress', ['Update to Dev', 'Update to Live'])
            ->update(['in_progress' => 'In Progress']);

        DB::table('testings')
            ->where('in_progress', 'Ongoing')
            ->update(['in_progress' => 'Open']);

        DB::table('testings')
            ->where('in_progress', 'Done')
            ->update(['in_progress' => 'Closed']);

        Schema::table('testings', function (Blueprint $table) {
            $table->enum('in_progress', [
                'Open',
                'In Progress',
                'Fixed',
                'Closed',
            ])->default('Open')->change();
        });
    }
};
