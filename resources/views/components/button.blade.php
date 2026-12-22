{{--
    @name Button
    @desc A single button component. Faux is used when a button is displayed inside a link (for example in link blocks).
    @param* link The Link field value (label, link type, target, title and aria label).
    @param as The wrapping element. Defaults to `a`.
    @param type `inline` if the button needs to be rendered as an inline button (the `buttonType` field).
    @param small Boolean. Renders a small button.
    @param faux Boolean. For faux button wrapped in an actual button/anchor.
    @param ariaLabel Override the aria label.
    @param class Add custom CSS classes.
--}}
@props(['link' => null, 'as' => 'a', 'type' => 'button', 'small' => false, 'faux' => false, 'ariaLabel' => null, 'class' => ''])

@use('App\Support\Button')

<!-- /components/button.blade.php -->
@if (filled($link?->getLabel()))
    <{{ $as }}
        {{ $attributes->class([$type === 'inline' ? 'button-inline' : 'button', 'button--small' => $small, $class]) }}
        @unless ($faux) {{ Button::attributes($link, $as) }} @endunless
        @if ($ariaLabel) aria-label="{{ $ariaLabel }}" @endif
    >
        <span>{{ Button::label($link) }}</span>

        @if (Button::opensInNewWindow($link))
            <span class="sr-only">{{ \CraftCms\Cms\t('(external link)', category: 'site') }}</span>
            <x-svg name="external" class="ml-1 size-3 fill-current" alt="" />
        @endif
    </{{ $as }}>
@endif
<!-- End: /components/button.blade.php -->
