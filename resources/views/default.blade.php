{{--
    @name Default
    @desc The default template with an outer wrapper grid as defined in `resources/css/peak.css`. It makes sure all blocks on a page get evenly spaced without having to worry about margins or paddings.
--}}

@extends('layout', ['title' => $entry->title])

@section('content')
    <!-- /default.blade.php -->
    <main class="page-builder" id="content">
        @foreach ($entry->pageBuilder->eagerly()->all() as $block)
            @includeIf('page_builder.' . \Illuminate\Support\Str::snake($block->getType()->handle), ['block' => $block])
        @endforeach
    </main>
    <!-- End: /default.blade.php -->
@endsection
