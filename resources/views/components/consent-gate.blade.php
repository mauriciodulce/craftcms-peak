{{--
    @name Consent gate
    @desc An extendable consent gate. Peak shows a consent overlay when Peak SEO's consent banner manages embeds; that banner isn't part of this boilerplate (SEO is pending), so embeds always render.
    @param aspectRatio Aspect ratio class. Defaults to `aspect-video`.
    @param class Add custom CSS classes.
    @slot append Content rendered after the embed (a caption, for example).
--}}
@props(['aspectRatio' => 'aspect-video', 'class' => ''])

<!-- /components/consent-gate.blade.php -->
<div class="{{ $class }}">
    <div @class(['relative', $aspectRatio])>
        {{ $slot }}
    </div>

    {{ $append ?? '' }}
</div>
<!-- End: /components/consent-gate.blade.php -->
