{{--
    @name Main navigation
    @desc The site's main navigation rendered on each page: a desktop and a mobile version.
--}}

<!-- /components/navigation/main.blade.php -->
@if (! empty($mainNavigation))
    {{-- Desktop: hidden on smaller screens, shown from md up. --}}
    <x-navigation.main-desktop />

    {{-- Mobile: hidden from md up. --}}
    <x-navigation.main-mobile />
@endif
<!-- End: /components/navigation/main.blade.php -->
