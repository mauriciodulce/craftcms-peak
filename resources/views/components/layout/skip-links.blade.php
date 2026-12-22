{{--
    @name Skip to links
    @desc The first buttons that pop up when a user tabs. This enables them to skip directly to specified areas.
--}}

<!-- /components/layout/skip-links.blade.php -->
<div {{ $attributes->class('z-50 text-sm font-bold text-white [&_a]:fixed [&_a]:px-4 [&_a]:py-2 [&_a]:-translate-y-24 [&_a]:opacity-0 [&_a]:top-4 [&_a]:left-8 [&_a]:bg-primary [&_a:focus]:translate-y-0 [&_a:focus]:opacity-100 [&_a]:outline-primary motion-safe:[&_a]:transition-transform') }}>
    <a href="#content">{{ \CraftCms\Cms\t('Skip to content', category: 'site') }}</a>
    {{ $slot }}
</div>
<!-- End: /components/layout/skip-links.blade.php -->
