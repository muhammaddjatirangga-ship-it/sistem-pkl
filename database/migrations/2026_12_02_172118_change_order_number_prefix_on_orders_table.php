<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Ubah nomor order lama dari format PKL menjadi ORD.
     *
     * Data lama memakai dua format: "TSI-PKL-2" dan "TSI PKL 2". Nomor yang
     * sudah dipakai dipertahankan, sedangkan nomor yang bentrok digeser ke
     * urutan berikutnya yang masih kosong.
     */
    public function up(): void
    {
        $this->renamePrefix('PKL', 'ORD');
    }

    /**
     * Kembalikan nomor order ke format PKL.
     */
    public function down(): void
    {
        $this->renamePrefix('ORD', 'PKL');
    }

    private function renamePrefix(string $from, string $to): void
    {
        $rows = DB::table('orders')
            ->where('no_order', 'like', "%{$from}%")
            ->get(['id', 'no_order'])
            ->sortBy(fn (object $row): array => [
                ! str_contains($row->no_order, "-{$from}-"),
                $row->id,
            ])
            ->values();

        $used = DB::table('orders')->pluck('no_order')->flip();

        foreach ($rows as $row) {
            $candidate = preg_replace(
                '/[\s-]*'.preg_quote($from, '/').'[\s-]*/i',
                "-{$to}-",
                $row->no_order
            );

            $candidate = trim((string) $candidate, '-');

            if ($candidate === $row->no_order) {
                continue;
            }

            if (preg_match('/^(.*)-(\d+)$/', $candidate, $matches) === 1) {
                $base = $matches[1];
                $sequence = (int) $matches[2];

                while ($used->has($candidate)) {
                    $sequence++;
                    $candidate = $base.'-'.$sequence;
                }
            }

            DB::table('orders')
                ->where('id', $row->id)
                ->update(['no_order' => $candidate]);

            $used->forget($row->no_order);
            $used->put($candidate, true);
        }
    }
};
