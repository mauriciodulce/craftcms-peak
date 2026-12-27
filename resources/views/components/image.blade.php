{{--
    @name Image
    @desc The image component. A sizeable image rendered in a figure tag with optional caption.
    @set page.article.image
    @param set The `image` entry (image, size and caption).
--}}
@props(['set'])

@php
    $size = (string) $set->size;
    $sizes = match ($size) {
        'md' => '(min-width: 1280px) 640px, (min-width: 768px) 50vw, 90vw',
        'lg' => '(min-width: 1280px) 960px, (min-width: 768px) 75vw, 90vw',
        'xl' => '(min-width: 1280px) 1150px, 90vw',
        default => '100vw',
    };
@endphp

<!-- /components/image.blade.php -->
<figure @class(['not-prose', \App\Support\Fluid::span($size)])>
    <x-craftcms-peak-tools::picture :image="$set->image->eagerly()->one()" class="w-full" :sizes="$sizes" />

    @if (filled($set->caption))
        <figcaption class="caption">{{ $set->caption }}</figcaption>
    @endif
</figure>
<!-- End: /components/image.blade.php -->
