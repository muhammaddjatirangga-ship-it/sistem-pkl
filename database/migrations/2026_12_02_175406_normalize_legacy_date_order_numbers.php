<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Ubah nomor order lama berformat tanggal (SINGKATAN-YYYYMMDD-XXX)
     * menjadi SINGKATAN-ORD-n dengan urutan kosong berikutnya.
     */
    public function up(): void
    {
        $used = DB::table('orders')->pluck('no_order')->flip();

        $rows = DB::table('orders')
            ->orderBy('id')
            ->get(['id', 'no_order'])
            ->filter(fn (object $row): bool => preg_match(
                '/^(.+)-\d{8}-\d+$/',
                $row->no_order
            ) === 1);

        foreach ($rows as $row) {
            preg_match('/^(.+)-\d{8}-\d+$/', $row->no_order, $matches);

            $prefix = $matches[1].'-ORD-';
            $sequence = 1;

            while ($used->has($prefix.$sequence)) {
                $sequence++;
            }

            $noOrder = $prefix.$sequence;

            DB::table('orders')
                ->where('id', $row->id)
                ->update(['no_order' => $noOrder]);

            $used->forget($row->no_order);
            $used->put($noOrder, true);
        }
    }

    /**
     * Nomor berbasis tanggal tidak dapat direkonstruksi tanpa menyimpan
     * pemetaan lama, sehingga rollback tidak mengubah data.
     */
    public function down(): void
    {
        //
    }
};
