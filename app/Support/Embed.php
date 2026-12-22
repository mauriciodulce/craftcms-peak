<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Video embed helpers (Statamic's `embed_url` modifier, used by Peak's video component).
 */
class Embed
{
    private const CLOUDFLARE_URL_PATTERN = '#^https?://(customer-[a-z0-9]+\.cloudflarestream\.com)/([a-z0-9]+)(/|/iframe/?|/watch/?)?(?:\?([^\s\#]*))?(?:\#\S*)?\z#i';

    /**
     * Turns a link to a YouTube, Vimeo or Cloudflare Stream video page into its
     * embeddable, privacy-enhanced equivalent (youtube-nocookie, Vimeo `dnt=1`).
     */
    public static function url(?string $url): ?string
    {
        if (blank($url)) {
            return $url;
        }

        if ($parts = self::cloudflareParts($url)) {
            return self::cloudflareUrl(...$parts);
        }

        if (Str::contains($url, 'vimeo')) {
            return self::vimeoUrl($url);
        }

        if (Str::contains($url, 'youtu.be')) {
            $url = str_replace('youtu.be', 'www.youtube.com/embed', $url);

            if (Str::contains($url, '?t=')) {
                $url = str_replace('?t=', '?start=', $url);
            }
        }

        if (Str::contains($url, 'youtube.com/watch?v=')) {
            $url = str_replace('watch?v=', 'embed/', $url);

            if (Str::contains($url, '&t=')) {
                $url = str_replace('&t=', '?start=', $url);
            }
        }

        if (Str::contains($url, 'youtube.com/shorts/')) {
            $url = str_replace('shorts/', 'embed/', $url);
        }

        if (Str::contains($url, 'youtube.com')) {
            $url = str_replace('youtube.com', 'youtube-nocookie.com', $url);
        }

        // Avoids SSL issues with the non-www host.
        if (Str::contains($url, '//youtube-nocookie.com')) {
            $url = str_replace('//youtube-nocookie.com', '//www.youtube-nocookie.com', $url);
        }

        if (Str::contains($url, '&') && ! Str::contains($url, '?')) {
            $url = Str::replaceFirst('&', '?', $url);
        }

        return $url;
    }

    private static function vimeoUrl(string $url): string
    {
        $url = str_replace('/vimeo.com', '/player.vimeo.com/video', $url);
        $hash = '';

        if (! Str::contains($url, 'progressive_redirect') && Str::substrCount($url, '/') > 4) {
            $hash = Str::afterLast($url, '/');
            $url = Str::beforeLast($url, '/');

            if (Str::contains($hash, '?')) {
                $url .= '?' . Str::after($hash, '?');
                $hash = Str::before($hash, '?');
            }
        }

        $params = '?dnt=1' . ($hash ? "&h={$hash}" : '');

        return Str::contains($url, '?') ? str_replace('?', $params . '&', $url) : $url . $params;
    }

    private static function cloudflareUrl(string $host, string $id, string $query): string
    {
        parse_str($query, $params);
        $query = http_build_query($params, '', '&', PHP_QUERY_RFC3986);

        return "https://{$host}/{$id}/iframe" . ($query ? "?{$query}" : '');
    }

    /**
     * @return array{0: string, 1: string, 2: string}|null
     */
    private static function cloudflareParts(string $url): ?array
    {
        if (! preg_match(self::CLOUDFLARE_URL_PATTERN, $url, $matches)) {
            return null;
        }

        // Player options only apply to the iframe, so a watch page's query string is dropped.
        $query = Str::startsWith(strtolower($matches[3] ?? ''), '/watch') ? '' : ($matches[4] ?? '');

        return [$matches[1], $matches[2], $query];
    }
}
