{{--
    @name Error: 404
    @desc The 404 error template. Renders the entry selected in the `configuration` single, or a default text when there's none.
--}}
@extends('layout', ['title' => \CraftCms\Cms\t('Page not found', category: 'site')])

@section('content')
    <!-- /errors/404.blade.php -->
    <main class="page-builder" id="content">
        @if ($entry)
            @include('craftcms-peak-seo::errors.entry-content')
        @else
            <section class="fluid-grid">
                <div class="span-md stack-4">
                    <h1>{{ \CraftCms\Cms\t('Page not found', category: 'site') }}</h1>
                    <p>{{ \CraftCms\Cms\t('The page you are looking for doesn’t exist or has been moved.', category: 'site') }}</p>
                    <a class="button" href="{{ $siteUrl }}"><span>{{ \CraftCms\Cms\t('Back to home', category: 'site') }}</span></a>
                </div>
            </section>
        @endif
    </main>
    <!-- End: /errors/404.blade.php -->
@endsection
