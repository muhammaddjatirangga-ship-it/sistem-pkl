<?php

namespace App\Support;

use Illuminate\Http\Request;

/**
 * Menyimpan URL terakhir sebuah halaman daftar (termasuk filter dan nomor
 * halaman) agar pagination tidak kembali ke halaman 1 saat pengguna membuka
 * detail, mengedit, atau kembali dari forum.
 */
class ListPagination
{
    public const SESSION_KEY = 'list_pagination_urls';

    /**
     * Simpan URL daftar saat ini untuk nama route tertentu.
     */
    public static function remember(Request $request, string $routeName): void
    {
        $urls = $request->session()->get(self::SESSION_KEY, []);

        if (! is_array($urls)) {
            $urls = [];
        }

        $urls[$routeName] = $request->fullUrl();

        $request->session()->put(self::SESSION_KEY, $urls);
    }

    /**
     * Simpan URL halaman ber-pagination yang route-nya punya parameter
     * (misalnya detail Project yang memuat tabel order), berdasarkan path.
     */
    public static function rememberPath(Request $request): void
    {
        $urls = $request->session()->get(self::SESSION_KEY, []);

        if (! is_array($urls)) {
            $urls = [];
        }

        $urls['path:'.ltrim($request->path(), '/')] = $request->fullUrl();

        $request->session()->put(self::SESSION_KEY, $urls);
    }

    /**
     * URL daftar terakhir untuk route tersebut, atau route biasa bila belum ada.
     *
     * @param  array<string, mixed>  $parameters
     */
    public static function url(string $routeName, array $parameters = []): string
    {
        $stored = self::storedUrl($routeName);

        if ($stored !== null) {
            return $stored;
        }

        return route($routeName, $parameters);
    }

    /**
     * URL daftar terakhir yang path-nya sama dengan path yang diminta.
     */
    public static function urlForPath(string $path): ?string
    {
        $normalizedPath = rtrim($path, '/');

        foreach (self::all() as $url) {
            $storedPath = parse_url($url, PHP_URL_PATH);

            if (is_string($storedPath) && rtrim($storedPath, '/') === $normalizedPath) {
                return $url;
            }
        }

        return null;
    }

    public static function storedUrl(string $routeName): ?string
    {
        $url = self::all()[$routeName] ?? null;

        return is_string($url) && $url !== '' ? $url : null;
    }

    /**
     * @return array<string, string>
     */
    private static function all(): array
    {
        $urls = session(self::SESSION_KEY, []);

        return is_array($urls) ? $urls : [];
    }
}
