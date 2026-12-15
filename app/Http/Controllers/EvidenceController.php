<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EvidenceController extends Controller
{
    /**
     * Tampilkan lampiran bukti dari disk public lewat route aplikasi,
     * supaya foto/video tetap muncul di dev/deploy tanpa bergantung
     * pada symlink public/storage.
     */
    public function show(Request $request, string $path): BinaryFileResponse|StreamedResponse
    {
        $path = ltrim($path, '/');

        abort_if(str_contains($path, '..'), 404);

        $disk = Storage::disk('public');

        abort_unless($disk->exists($path), 404);

        $headers = [
            'Cache-Control' => 'private, max-age=3600',
        ];

        if (config('filesystems.disks.public.driver') === 'local') {
            return response()->file($disk->path($path), $headers);
        }

        return $disk->response($path, null, $headers);
    }
}
