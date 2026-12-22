{{--
    @name Browser appearance
    @desc The browser appearance snippet for the `<head>` to include browser specific meta tags and the generated favicons.
--}}
@php
    $appearance = $browserAppearance;
    $faviconsPath = '/favicons/' . $currentSite->handle;
    $svg = $appearance?->faviconSvg?->one();
    $safariIcon = $appearance?->safariIcon?->one();
@endphp

<!-- /components/layout/browser-appearance.blade.php -->
@if ($appearance?->disableTelephoneDetection)
    <meta name="format-detection" content="telephone=no">
@endif
@if ($appearance?->disableEmailDetection)
    <meta name="format-detection" content="email=no">
@endif
@if ($appearance?->disableAddressDetection)
    <meta name="format-detection" content="address=no">
@endif

@if ($appearance?->useFavicons)
    {{-- SVG of any size, main icon --}}
    @if ($svg)
        <link rel="icon" href="{{ $svg->getUrl() }}" type="image/svg+xml">
    @endif
    <link rel="alternate icon" sizes="16x16" href="{{ $faviconsPath }}/favicon.ico" type="image/x-icon">

    {{-- Safari fallback icon --}}
    @if ($safariIcon)
        <link rel="icon" href="{{ $safariIcon->getUrl(['width' => 16, 'height' => 16, 'mode' => 'crop']) }}" sizes="16x16">
        <link rel="icon" href="{{ $safariIcon->getUrl(['width' => 32, 'height' => 32, 'mode' => 'crop']) }}" sizes="32x32">
    @else
        <link rel="icon" href="{{ $faviconsPath }}/favicon-16x16.png" sizes="16x16">
        <link rel="icon" href="{{ $faviconsPath }}/favicon-32x32.png" sizes="32x32">
    @endif
@endif

{{-- site.webmanifest for PWA's. --}}
<link rel="manifest" href="{{ route('manifest') }}">

{{-- A stacked JS section essential when you use the theme toggle (dark mode) preset. --}}
@stack('theme_toggle')
<!-- End: /components/layout/browser-appearance.blade.php -->
