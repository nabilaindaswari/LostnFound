<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

abstract class Controller
{
    /**
     * Simpan URL asal yang valid di session agar tombol kembali menuju posisi sebelumnya.
     */
    protected function resolveBackUrl(Request $request, string $key, string $fallbackUrl, array $ignorePaths = []): string
    {
        $previous = url()->previous();
        $current = $request->fullUrl();
        $appHost = parse_url(config('app.url'), PHP_URL_HOST) ?: $request->getHost();
        $prevHost = parse_url($previous, PHP_URL_HOST);
        $prevPath = parse_url($previous, PHP_URL_PATH) ?: '';

        $isSameApp = ! $prevHost || $prevHost === $appHost || $prevHost === $request->getHost();
        $isSameUrl = rtrim($previous, '/') === rtrim($current, '/');

        $ignored = false;
        foreach ($ignorePaths as $pattern) {
            if ($prevPath !== '' && str_contains($prevPath, $pattern)) {
                $ignored = true;
                break;
            }
        }

        if ($previous && $isSameApp && ! $isSameUrl && ! $ignored) {
            $request->session()->put($key, $previous);
        }

        return $request->session()->get($key, $fallbackUrl);
    }
}
