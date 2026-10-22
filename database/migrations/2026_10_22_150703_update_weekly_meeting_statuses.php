<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Status weekly meeting lama -> status baru.
        // "Sudah Dibahas" dianggap selesai, "Perlu Tindak Lanjut" dianggap masih dikerjakan.
        $mapping = [
            'sudah_dibahas' => 'done',
            'perlu_tindak_lanjut' => 'on_progress',
        ];

        foreach ($mapping as $lama => $baru) {
            DB::table('orders')
                ->where('weekly_meeting_status', $lama)
                ->update(['weekly_meeting_status' => $baru]);

            DB::table('weekly_meeting_order')
                ->where('status', $lama)
                ->update(['status' => $baru]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $mapping = [
            'done' => 'sudah_dibahas',
            'on_progress' => 'perlu_tindak_lanjut',
        ];

        foreach ($mapping as $baru => $lama) {
            DB::table('orders')
                ->where('weekly_meeting_status', $baru)
                ->update(['weekly_meeting_status' => $lama]);

            DB::table('weekly_meeting_order')
                ->where('status', $baru)
                ->update(['status' => $lama]);
        }
    }
};
