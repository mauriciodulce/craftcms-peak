{{--
    @name Picture
    @desc The picture component. A responsive imageset in a picture element (port of the statamic-peak-tools `picture` tag, with Craft image transforms). See `resources/views/components/image.blade.php` for an example on how to use this.
    @param* image An image asset.
    @param* sizes The sizes attribute. Something like `(min-width: 768px) 55vw, 90vw` for example.
    @param aspectRatio Pass in an aspect ratio to crop the image. Example: `16/9`.
    @param sources Array of art direction sources with media queries. Each source should have `image`, `media`, and optionally `aspectRatio` and `sizes`.
    @param preload Boolean. Whether to push a preload link to the head for LCP optimization.
    @param class Add optional CSS classes.
    @param cover Boolean. Whether the image should cover the parent. Uses the focal point.
    @param contain Boolean. Whether the image should be contained in the parent. Uses the focal point.
    @param lazy Boolean. Whether the image should be natively lazy loaded. Defaults to true.
    @param fetchpriority The fetchpriority attribute.
    @param quality Set image quality. Defaults to 85.
--}}
@props([
    'image' => null,
    'sizes' => \App\Support\Picture::SIZES,
    'aspectRatio' => null,
    'sources' => [],
    'preload' => false,
    'class' => '',
    'cover' => false,
    'contain' => false,
    'lazy' => true,
    'fetchpriority' => null,
    'quality' => 85,
])

@use('App\Support\Picture')

@php
    $ratio = Picture::ratio($aspectRatio);
    $focus = $image?->getHasFocalPoint() ? $image->getFocalPoint(true) : null;
    $classes = match (true) {
        (bool) $cover => trim("object-cover w-full h-full object-(--focal-point) {$class}"),
        (bool) $contain => trim("object-contain w-full h-full object-(--focal-point) {$class}"),
        default => $class,
    };
    $style = ($cover || $contain) && $focus ? "--focal-point: {$focus}" : null;
    $alt = $image ? Picture::alt($image) : '';
@endphp

@if ($image)
    @if ($preload && ! Picture::isPassthrough($image))
        @push('head')
            <link rel="preload" as="image" imagesrcset="{{ Picture::srcset($image, array_key_first(Picture::FORMATS), $ratio, $quality) }}" imagesizes="{{ $sizes }}" type="{{ reset(Picture::FORMATS) }}" fetchpriority="high">
        @endpush
    @endif

    <!-- picture tag -->
    <picture>
        @unless (Picture::isPassthrough($image))
            @foreach ($sources as $source)
                @continue (empty($source['image']) || empty($source['media']))
                @foreach (Picture::FORMATS as $format => $mimeType)
                    <source
                        media="{{ $source['media'] }}"
                        srcset="{{ Picture::srcset($source['image'], $format, Picture::ratio($source['aspectRatio'] ?? $aspectRatio), $quality) }}"
                        sizes="{{ $source['sizes'] ?? $sizes }}"
                        type="{{ $mimeType }}"
                    >
                @endforeach
            @endforeach

            @foreach (Picture::FORMATS as $format => $mimeType)
                <source
                    srcset="{{ Picture::srcset($image, $format, $ratio, $quality) }}"
                    sizes="{{ $sizes }}"
                    type="{{ $mimeType }}"
                >
            @endforeach
        @endunless

        <img
            width="{{ $image->getWidth() }}"
            height="{{ $image->getHeight() }}"
            src="{{ Picture::isPassthrough($image) ? $image->getUrl() : Picture::fallbackUrl($image, $quality) }}"
            alt="{{ $alt }}"
            class="{{ $classes }}"
            @if ($style) style="{{ $style }}" @endif
            @if ($alt === '') aria-hidden="true" @endif
            @if ($lazy) loading="lazy" @endif
            @if ($fetchpriority) fetchpriority="{{ $fetchpriority }}" @endif
        >
    </picture>
    <!-- End: picture tag -->
@endif
