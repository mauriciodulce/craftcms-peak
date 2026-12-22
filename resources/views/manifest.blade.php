@php
    $faviconsPath = '/favicons/' . $currentSite->handle;
    $override512 = $browserAppearance?->override512?->one();
    $override180 = $browserAppearance?->override180?->one();

    $manifest = [
        'name' => $siteName,
        'display' => $browserAppearance?->displayStandalone ? 'standalone' : 'fullscreen',
    ];

    if ($browserAppearance?->useFavicons) {
        $manifest['icons'] = [
            [
                'src' => $override512?->getUrl(['width' => 512, 'height' => 512, 'mode' => 'crop']) ?? "{$faviconsPath}/icon-512.png",
                'sizes' => '512x512',
                'type' => 'image/png',
            ],
            [
                'src' => $override180?->getUrl(['width' => 180, 'height' => 180, 'mode' => 'crop']) ?? "{$faviconsPath}/icon-180.png",
                'sizes' => '180x180',
                'type' => 'image/png',
            ],
        ];
    }
@endphp
{!! json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
