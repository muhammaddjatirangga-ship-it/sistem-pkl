<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Order Done QC / Done – To Live selalu berstatus meeting Done. Rapikan
     * data lama yang terlanjur Overdue / On Progress / Belum Dibahas.
     */
    public function up(): void
    {
        DB::table('orders')
            ->whereIn('status', ['qc', 'live'])
            ->where('weekly_meeting_status', '!=', 'done')
            ->update(['weekly_meeting_status' => 'done']);

        DB::table('weekly_meeting_order')
            ->whereIn('order_id', function ($query) {
                $query->select('id')
                    ->from('orders')
                    ->whereIn('status', ['qc', 'live']);
            })
            ->where('status', '!=', 'done')
            ->update(['status' => 'done']);
    }

    /**
     * Status sebelumnya tidak dapat direkonstruksi, jadi tidak dibalik.
     */
    public function down(): void
    {
        //
    }
};
