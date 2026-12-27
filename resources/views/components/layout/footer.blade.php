{{--
    @name Footer
    @desc The sites footer rendered on each page. Copyright comes from the `copyright` content block of the `configuration` single, accounts from the `socialMedia` single.
--}}
@php
    $copyright = $configuration?->copyright;
    $since = $copyright?->copyrightSince;
    $year = now()->format('Y');
@endphp

<!-- /components/layout/footer.blade.php -->
<footer class="fluid-grid py-4 mt-auto">
    <div class="span-content flex flex-col gap-4 md:flex-row md:justify-between md:items-center">
        <div class="flex flex-col gap-4 md:flex-row text-xs font-bold">
            <span>
                &copy; {{ $since ?: $year }}
                @if ($since && $since != $year)
                    - {{ $year }}
                @endif
                {{ $copyright?->copyrightName ?: $siteName }}
            </span>

            {{-- Let's users reset consent when you use the consent banner. --}}
            <x-craftcms-peak-seo::reset-consent />
        </div>

        @if ($socialMedia)
            <div class="flex">
                @foreach ($socialMedia as $social)
                    <a class="p-1 text-neutral" href="{{ $social['url'] }}" rel="noopener{{ $social['type'] === 'mastodon' ? ' me' : '' }}" aria-label="{{ $siteName }} {{ \CraftCms\Cms\t('on', category: 'site') }} {{ ucfirst($social['type']) }}" target="_blank"><x-svg :name="$social['type']" class="w-4 h-4 overflow-visible fill-current" /></a>
                @endforeach
            </div>
        @endif
    </div>
</footer>
<!-- End: /components/layout/footer.blade.php -->
