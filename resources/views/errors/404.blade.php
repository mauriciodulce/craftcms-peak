{{--
    @name Error: 404
    @desc The 404 error template. Craft 6 looks for `errors/{statusCode}`, then `errors/error`.
--}}
<x-layout :title="\CraftCms\Cms\t('Page not found', category: 'site')">
    <main class="page-builder" id="content">
        <section class="fluid-grid">
            <div class="span-md stack-4">
                <h1>{{ \CraftCms\Cms\t('Page not found', category: 'site') }}</h1>
                <p>{{ \CraftCms\Cms\t('The page you are looking for doesn’t exist or has been moved.', category: 'site') }}</p>
                <a class="button" href="{{ $siteUrl }}"><span>{{ \CraftCms\Cms\t('Back to home', category: 'site') }}</span></a>
            </div>
        </section>
    </main>
</x-layout>
