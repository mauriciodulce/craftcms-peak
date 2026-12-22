{{--
    @name Logo
    @desc The logo component with a `width` attribute.
--}}
@props(['width' => null])

<!-- /components/logo.blade.php -->
<a
    aria-label="{{ \CraftCms\Cms\t('Homepage', category: 'site') }}"
    href="{{ $siteUrl }}"
>
    <img src="/visuals/statamic-peak-logo.svg" {{ $attributes->class('select-none') }} width="{{ $width }}" alt="" aria-hidden="true"/>
</a>
<!-- End: /components/logo.blade.php -->
