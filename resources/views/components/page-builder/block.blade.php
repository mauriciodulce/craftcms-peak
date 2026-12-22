{{--
    @name Page builder block
    @desc The page builder block wrapper.
    @param class Add custom CSS classes.
--}}
@props(['class' => ''])

<section @class(['fluid-grid', $class])>
    {{ $slot }}
</section>
