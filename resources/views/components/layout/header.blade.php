{{--
    @name Header
    @desc The sites header rendered on each page.
--}}

<!-- /components/layout/header.blade.php -->
<header class="fluid-grid py-4">
    <div class="span-content flex justify-between items-center">
        {{-- Make components you want to use for the header or use and edit premade examples like the following ones. --}}
        <x-logo width="120" />
        <x-navigation.main />
    </div>
</header>
<!-- End: /components/layout/header.blade.php -->
