<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Feature bawaan dropdown. Urutan array = urutan tampil di dropdown.
     *
     * @var array<int, string>
     */
    private array $daftarFeature = [
        'View List',
        'New Data',
        'Edit Data',
        'Print Data',
        'Page Feature',
        'ALL',
        'Other',
    ];

    /**
     * Isi feature bawaan agar dropdown Feature tidak kosong setelah migrate.
     */
    public function up(): void
    {
        $now = now();

        foreach ($this->daftarFeature as $index => $nama) {
            DB::table('features')->insertOrIgnore([
                'nama' => $nama,
                'urutan' => $index + 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    /**
     * Feature bawaan tidak dihapus karena mungkin sudah dipakai order.
     */
    public function down(): void
    {
        //
    }
};
