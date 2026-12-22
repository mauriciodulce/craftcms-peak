{{--
    @name Video
    @desc The video component. A sizeable YouTube or Vimeo video rendered in a responsive container with an optional caption.
    @set page.article.video
    @param set The `video` entry (size, video URL and caption).
--}}
@props(['set'])

<!-- /components/video.blade.php -->
<x-consent-gate :class="'not-prose ' . \App\Support\Fluid::span($set->size)">
    <iframe class="absolute top-0 left-0 w-full h-full" width="100%" src="{{ \App\Support\Embed::url($set->videoUrl) }}" height="auto" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>

    <x-slot:append>
        @if (filled($set->caption))
            <span class="caption">{{ $set->caption }}</span>
        @endif
    </x-slot:append>
</x-consent-gate>
<!-- End: /components/video.blade.php -->
