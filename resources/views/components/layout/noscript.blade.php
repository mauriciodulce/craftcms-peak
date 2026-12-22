{{--
    @name noscript
    @desc Disable the hiding of x-cloak elements when a user doesn't have Javascript enabled so content is still accessible.
--}}

<!-- /components/layout/noscript.blade.php -->
@unless (request()->isPreview())
    <noscript>
        <p class="relative z-50 py-3 px-4 bg-gray-100 border-b border-gray-200 text-center font-bold text-xs text-gray-600">{{ \CraftCms\Cms\t('This website requires Javascript for some parts to function properly. Your experience may vary.', category: 'site') }}</p>
    </noscript>

    @craftHtml('<noscript><style>nav.hidden, nav ul [x-cloak], nav ul li ul { display: block !important; }</style></noscript>', \CraftCms\Cms\View\Enums\Position::Head)
@endunless
<!-- End: /components/layout/noscript.blade.php -->
