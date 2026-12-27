{{--
    @name Main navigation
    @desc The site's main navigation rendered on each page: a desktop and a mobile version.
--}}

<!-- /navigation/main.blade.php -->
@if (! empty($mainNavigation))
    {{-- Desktop: hidden on smaller screens, shown from md up. --}}
    @include('navigation.main-desktop')

    {{-- Mobile: hidden from md up. --}}
    @include('navigation.main-mobile')
@endif
<!-- End: /navigation/main.blade.php -->
