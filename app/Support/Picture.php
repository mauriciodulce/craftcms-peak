<?php

namespace App\Support;

use CraftCms\Cms\Asset\Elements\Asset;

/**
 * Responsive image helpers: port of the `picture` tag from statamic-peak-tools
 * (`src/Tags/Picture.php`), with Craft image transforms in place of Glide.
 */
class Picture
{
    /** Peak's `statamic-peak-tools.picture.default_widths`. */
    public const WIDTHS = [320, 480, 640, 768, 1024, 1280, 1440, 1536, 1680];

    /** Peak's `statamic-peak-tools.picture.default_formats`, preferred first. */
    public const FORMATS = [
        'avif' => 'image/avif',
        'webp' => 'image/webp',
        'jpg' => 'image/jpeg',
    ];

    public const SIZES = '(min-width: 1280px) 640px, (min-width: 768px) 50vw, 90vw';

    /**
     * SVG and GIF images are output as they are, without transforms.
     */
    public static function isPassthrough(Asset $asset): bool
    {
        return in_array(strtolower($asset->getExtension()), ['svg', 'gif'], true);
    }

    /**
     * Height-to-width ratio for an aspect ratio such as `16/9`; null keeps the image's own.
     */
    public static function ratio(?string $aspectRatio): ?float
    {
        if (! $aspectRatio || ! str_contains($aspectRatio, '/')) {
            return null;
        }

        [$width, $height] = array_map('floatval', explode('/', trim($aspectRatio)));

        return $width > 0 ? $height / $width : null;
    }

    /**
     * The `srcset` for one format: every width, cropped around the focal point when a ratio is given.
     */
    public static function srcset(Asset $asset, string $format, ?float $ratio, int $quality = 85): string
    {
        $ratio ??= self::ownRatio($asset);

        return collect(self::WIDTHS)
            ->map(fn (int $width) => self::url($asset, $width, $ratio ? (int) round($width * $ratio) : null, $format, $quality) . " {$width}w")
            ->implode(', ');
    }

    /**
     * The fallback `src`: 1024px wide in the image's original format.
     */
    public static function fallbackUrl(Asset $asset, int $quality = 85): string
    {
        $ratio = self::ownRatio($asset) ?? 1;

        return self::url($asset, 1024, (int) round(1024 * $ratio), null, $quality);
    }

    /**
     * The alt text, ending with a period so screen readers pause after it.
     */
    public static function alt(Asset $asset): string
    {
        $alt = trim((string) $asset->alt);

        if ($alt !== '' && ! preg_match('/[.!?]$/', $alt)) {
            $alt .= '.';
        }

        return $alt;
    }

    private static function ownRatio(Asset $asset): ?float
    {
        $width = $asset->getWidth();
        $height = $asset->getHeight();

        return $width && $height ? $height / $width : null;
    }

    private static function url(Asset $asset, int $width, ?int $height, ?string $format, int $quality): string
    {
        return $asset->transform(array_filter([
            'width' => $width,
            'height' => $height,
            'format' => $format,
            'quality' => $quality,
            'mode' => 'crop',
        ], fn ($value) => $value !== null))->url;
    }
}
