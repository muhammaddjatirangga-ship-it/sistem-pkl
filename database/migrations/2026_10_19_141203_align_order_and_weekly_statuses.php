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
        // "done" lama dianggap sudah selesai di production.
        DB::table('orders')->where('status', 'done')->update(['status' => 'live']);
        DB::table('order_progress_logs')->where('status', 'done')->update(['status' => 'live']);

        // Status weekly meeting lama -> Belum / Sudah Dibahas.
        DB::table('orders')
            ->whereIn('weekly_meeting_status', ['belum_dijadwalkan', 'terjadwal'])
            ->update(['weekly_meeting_status' => 'belum_dibahas']);

        DB::table('orders')
            ->where('weekly_meeting_status', 'dibahas')
            ->update(['weekly_meeting_status' => 'sudah_dibahas']);

        DB::table('weekly_meeting_order')
            ->whereIn('status', ['terjadwal'])
            ->update(['status' => 'belum_dibahas']);

        DB::table('weekly_meeting_order')
            ->where('status', 'dibahas')
            ->update(['status' => 'sudah_dibahas']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('orders')
            ->where('weekly_meeting_status', 'belum_dibahas')
            ->update(['weekly_meeting_status' => 'terjadwal']);

        DB::table('orders')
            ->where('weekly_meeting_status', 'sudah_dibahas')
            ->update(['weekly_meeting_status' => 'dibahas']);

        DB::table('orders')
            ->where('weekly_meeting_status', 'perlu_tindak_lanjut')
            ->update(['weekly_meeting_status' => 'dibahas']);

        DB::table('weekly_meeting_order')
            ->where('status', 'belum_dibahas')
            ->update(['status' => 'terjadwal']);

        DB::table('weekly_meeting_order')
            ->where('status', 'sudah_dibahas')
            ->update(['status' => 'dibahas']);

        DB::table('weekly_meeting_order')
            ->where('status', 'perlu_tindak_lanjut')
            ->update(['status' => 'dibahas']);
    }
};
