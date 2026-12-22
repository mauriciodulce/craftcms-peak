{{--
    @name SVG
    @desc Inlines an SVG from `resources/svg/{name}.svg` (Peak's `svg` tag). Extra attributes go on the <svg> element.
    @param name The file name without extension.
--}}
@props(['name'])

@php
    $path = resource_path("svg/{$name}.svg");
    $svg = is_file($path) ? file_get_contents($path) : '';
@endphp

@if ($svg)
    {!! preg_replace('/<svg\b/', '<svg ' . $attributes->merge(['aria-hidden' => 'true', 'focusable' => 'false'])->toHtml(), $svg, 1) !!}
@endif
