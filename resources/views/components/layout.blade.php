{{--
    @name Layout
    @desc The default layout file. Every page template wraps its content in <x-layout>.
    @param title Optional title of a page without an entry, prepended to the site name.
    @param entry Optional current entry (used by the SEO tags and the toolbar's edit link).
--}}
@props(['title' => null, 'entry' => null])

<!-- /components/layout.blade.php -->
<!doctype html>
<html lang="{{ substr($currentSite->language ?? app()->getLocale(), 0, 2) }}" class="antialiased scroll-smooth scroll-pt-4">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @include('craftcms-peak-seo::snippets.seo')
        @include('craftcms-peak-tools::snippets.browser-appearance')
        @stack('head')
        @craftHead
    </head>
    <body class="flex flex-col min-h-screen bg-white">
        @craftBeginBody
        @stack('seo_body')
        @include('craftcms-peak-tools::snippets.noscript')
        <x-craftcms-peak-tools::skip-links />
        <x-craftcms-peak-tools::toolbar :entry="$entry" />

        <x-layout.header />
        {{ $slot }}
        <x-layout.footer />

        @stack('body')
        @craftEndBody
    </body>
</html>
<!-- End: /components/layout.blade.php -->
