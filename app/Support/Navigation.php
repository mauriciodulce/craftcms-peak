<?php

namespace App\Support;

/**
 * Navigation helpers (ported from dulce-site `_macros/navigation.twig`).
 */
class Navigation
{
    /**
     * Whether a link points to the current request.
     *
     * Link fields often hold absolute URLs while the request path is relative.
     * Fragment-only links (`#`, `#id`) never match, and external URLs only match
     * on the exact URL.
     */
    public static function isCurrent(?string $url): bool
    {
        $href = trim((string) $url);
        $href = explode('#', explode('?', $href)[0])[0];

        if ($href === '') {
            return false;
        }

        $request = request();

        if ($href === $request->url() || $href === $request->fullUrl()) {
            return true;
        }

        $path = trim($request->path(), '/');
        $path = $path === '/' ? '' : $path;
        $siteBase = rtrim(url('/'), '/');

        if (str_starts_with($href, $siteBase)) {
            return trim(substr($href, strlen($siteBase)), '/') === $path;
        }

        if (str_starts_with($href, '/') && ! str_starts_with($href, '//')) {
            return trim($href, '/') === $path;
        }

        return false;
    }
}
