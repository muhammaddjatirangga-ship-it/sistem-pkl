<?php

namespace App\Http\Middleware;

use App\Support\ListPagination;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Mencatat URL halaman daftar dan mempertahankan nomor halaman saat redirect
 * kembali ke daftar setelah simpan / ubah / hapus data.
 */
class RememberListPagination
{
    /**
     * Route yang menampilkan tabel dengan pagination.
     *
     * @var list<string>
     */
    private const LIST_ROUTES = [
        'siswa.laporan',
        'siswa.testing.index',
        'siswa.projects.index',
        'siswa.saran.index',
        'pembimbing.laporan.index',
        'pembimbing.testing.index',
        'pembimbing.temuan.index',
        'pembimbing.orders.index',
        'pembimbing.projects.index',
        'pembimbing.push.index',
        'pembimbing.weekly.index',
        'pembimbing.features.index',
        'programmer.laporan.index',
        'programmer.orders.index',
        'programmer.weekly.index',
        'admin.user.index',
    ];

    /**
     * Route ber-parameter yang juga memuat tabel ber-pagination.
     *
     * @var list<string>
     */
    private const DYNAMIC_LIST_ROUTES = [
        'pembimbing.projects.show',
        'siswa.projects.show',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $routeName = (string) $request->route()?->getName();

        if ($request->isMethod('GET') && in_array($routeName, self::LIST_ROUTES, true)) {
            ListPagination::remember($request, $routeName);
        }

        if ($request->isMethod('GET') && in_array($routeName, self::DYNAMIC_LIST_ROUTES, true)) {
            ListPagination::rememberPath($request);
        }

        $response = $next($request);

        if ($request->isMethod('GET') || ! $response instanceof RedirectResponse) {
            return $response;
        }

        $this->preserveListState($response);

        return $response;
    }

    private function preserveListState(RedirectResponse $response): void
    {
        $target = $response->getTargetUrl();
        $parts = parse_url($target);

        if (! is_array($parts) || ! isset($parts['path'])) {
            return;
        }

        $storedUrl = ListPagination::urlForPath($parts['path']);

        if ($storedUrl === null) {
            return;
        }

        parse_str($parts['query'] ?? '', $targetQuery);
        parse_str((string) parse_url($storedUrl, PHP_URL_QUERY), $storedQuery);

        // Parameter filter dan nomor halaman dari daftar ikut dikembalikan
        // bila target redirect belum menentukan nilainya sendiri.
        $changed = false;

        foreach ($storedQuery as $key => $value) {
            if (! array_key_exists($key, $targetQuery)) {
                $targetQuery[$key] = $value;
                $changed = true;
            }
        }

        if (! $changed) {
            return;
        }

        $base = '';

        if (isset($parts['scheme'], $parts['host'])) {
            $base .= $parts['scheme'].'://'.$parts['host'];

            if (isset($parts['port'])) {
                $base .= ':'.$parts['port'];
            }
        }

        $base .= $parts['path'];
        $newTarget = $base.'?'.http_build_query($targetQuery);

        if (isset($parts['fragment'])) {
            $newTarget .= '#'.$parts['fragment'];
        }

        $response->setTargetUrl($newTarget);
    }
}
