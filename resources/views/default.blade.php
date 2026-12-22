{{--
    @name Default
    @desc The default template with an outer wrapper grid as defined in `resources/css/peak.css`. It makes sure all blocks on a page get evenly spaced without having to worry about margins or paddings.
--}}

<x-layout :title="$entry->title" :entry="$entry">
    <!-- /default.blade.php -->
    <main class="page-builder" id="content">
        @foreach ($entry->pageBuilder->eagerly()->all() as $block)
            @php($component = 'page-builder.' . \Illuminate\Support\Str::kebab($block->getType()->handle))
            @if (view()->exists("components.{$component}"))
                <x-dynamic-component :component="$component" :block="$block" />
            @endif
        @endforeach
    </main>
    <!-- End: /default.blade.php -->
</x-layout>
