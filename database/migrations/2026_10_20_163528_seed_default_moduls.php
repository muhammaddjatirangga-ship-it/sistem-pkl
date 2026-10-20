<?php

use App\Models\Modul;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Masukkan daftar modul bawaan agar bisa dipakai dan dihapus seperti modul lain.
     */
    public function up(): void
    {
        $sekarang = now();

        $data = array_map(fn (string $nama): array => [
            'nama' => $nama,
            'created_at' => $sekarang,
            'updated_at' => $sekarang,
        ], Modul::DAFTAR_MODUL);

        DB::table('moduls')->insertOrIgnore($data);
    }

    /**
     * Hapus kembali daftar modul bawaan.
     */
    public function down(): void
    {
        DB::table('moduls')->whereIn('nama', Modul::DAFTAR_MODUL)->delete();
    }
};
