<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Sama seperti catatan di Laporan Harian: setiap pembimbing punya
     * MAKSIMAL SATU catatan untuk setiap saran perbaikan.
     */
    public function up(): void
    {
        Schema::create('catatan_saran', function (Blueprint $table) {
            $table->id();

            $table->foreignId('saran_perbaikan_id')
                ->constrained('saran_perbaikans')
                ->cascadeOnDelete();

            $table->foreignId('pembimbing_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->text('catatan');

            $table->timestamps();

            $table->unique([
                'saran_perbaikan_id',
                'pembimbing_id',
            ]);
        });

        // Pindahkan catatan lama (kolom saran_perbaikans.catatan_revisi)
        // ke tabel baru supaya tidak hilang. Kolom lamanya TIDAK dihapus.
        if (Schema::hasColumn('saran_perbaikans', 'catatan_revisi')) {
            $lama = DB::table('saran_perbaikans')
                ->whereNotNull('catatan_revisi')
                ->where('catatan_revisi', '!=', '')
                ->whereNotNull('reviewed_by')
                ->get();

            foreach ($lama as $row) {
                DB::table('catatan_saran')->insert([
                    'saran_perbaikan_id' => $row->id,
                    'pembimbing_id' => $row->reviewed_by,
                    'catatan' => $row->catatan_revisi,
                    'created_at' => $row->reviewed_at ?? $row->updated_at,
                    'updated_at' => $row->reviewed_at ?? $row->updated_at,
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('catatan_saran');
    }
};