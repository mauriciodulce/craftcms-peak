<?php

namespace App\Support;

use CraftCms\Cms\Entry\Elements\Entry;
use CraftCms\Cms\Support\Facades\Sites;
use Illuminate\Support\Facades\Storage;

/**
 * Generates favicons and PWA icons from the `browserAppearance` SVG (ported from Peak tools).
 *
 * Files are written to the `favicons` disk under `{siteHandle}/`. Requires the PHP Imagick module.
 */
class Favicons
{
    public static function generate(): void
    {
        foreach (Sites::getAllSites() as $site) {
            $settings = Entry::find()->section('browserAppearance')->siteId($site->id)->one();

            // Skip sites which do not use favicons
            if (! $settings?->useFavicons || ! ($svg = $settings->faviconSvg?->one())) {
                continue;
            }

            $contents = $svg->getContents();
            $background = $settings->faviconBackground?->getHex() ?? '#ffffff';

            self::createThumbnail($contents, $site->handle . '/icon-180.png', 'png32', 180, 180, $background, 15);
            self::createThumbnail($contents, $site->handle . '/icon-512.png', 'png32', 512, 512, $background, 15);
            self::createThumbnail($contents, $site->handle . '/favicon-16x16.png', 'png32', 16, 16, 'transparent', false);
            self::createThumbnail($contents, $site->handle . '/favicon-32x32.png', 'png32', 32, 32, 'transparent', false);
            self::createThumbnail($contents, $site->handle . '/favicon.ico', 'ico', 32, 32, 'transparent', false);
        }
    }

    protected static function createThumbnail(string $svg, string $export, string $format, int $width, int $height, string $background, int|false $border): void
    {
        $svgObj = simplexml_load_string($svg);
        $viewBox = explode(' ', (string) $svgObj['viewBox']);
        $viewBoxWidth = (float) $viewBox[2];
        $viewBoxHeight = (float) $viewBox[3];
        $ratio = $viewBoxWidth >= $viewBoxHeight ? $width / $viewBoxWidth : $height / $viewBoxHeight;

        $img = new \Imagick;
        $img->setResolution($viewBoxWidth * $ratio * 2, $viewBoxHeight * $ratio * 2);
        $img->setBackgroundColor(new \ImagickPixel($background));
        $img->readImageBlob($svg);
        $img->resizeImage((int) ($viewBoxWidth * $ratio), (int) ($viewBoxHeight * $ratio), \Imagick::FILTER_LANCZOS, 1);

        if ($viewBoxWidth >= $viewBoxHeight) {
            $compensateHeight = $height - ($viewBoxHeight * $ratio);
            $img->extentImage($width, (int) ($height - $compensateHeight / 2), 0, (int) ($compensateHeight * -.5));
        } else {
            $compensateWidth = $width - ($viewBoxWidth * $ratio);
            $img->extentImage((int) ($width - $compensateWidth / 2), $height, (int) ($compensateWidth * -.5), 0);
        }
        $img->extentImage($width, $height, 0, 0);

        if ($border) {
            $img->borderImage($background, $border, $border);
            $img->resizeImage($width, $height, \Imagick::FILTER_LANCZOS, 1);
        }

        $img->setImageFormat($format);
        Storage::disk('favicons')->put($export, $img->getImageBlob());
        $img->clear();
        $img->destroy();
    }
}
