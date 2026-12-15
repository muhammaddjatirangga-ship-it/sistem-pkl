<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class Evidence
{
    /**
     * URL route untuk menampilkan lampiran bukti.
     *
     * Versi dari waktu ubah file ditambahkan sebagai query string supaya
     * browser tidak memakai cache lama saat file bukti berubah atau diperbaiki.
     */
    public static function url(?string $path): string
    {
        $path = ltrim((string) $path, '/');

        $url = route('evidence.show', ['path' => $path]);

        $disk = Storage::disk('public');

        if ($path !== '' && $disk->exists($path)) {
            $url .= '?v='.$disk->lastModified($path);
        }

        return $url;
    }
}
