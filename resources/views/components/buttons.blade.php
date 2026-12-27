{{--
    @name Buttons
    @desc Multiple buttons component calling in `resources/views/components/button.blade.php`.
    @set page.article.buttons
    @param set The `buttons` entry when called as a CKEditor set (in an article).
    @param buttons The `button` entries when called from any other component or template.
    @param class Add custom CSS classes (not used as a CKEditor set).
--}}
@props(['set' => null, 'buttons' => null, 'class' => ''])

@php
    $buttons = $set ? $set->buttons->eagerly()->all() : collect($buttons)->all();
@endphp

<!-- /components/buttons.blade.php -->
@if ($buttons)
    @if ($set)
        {{-- Add a size utility and use different styling when called as a CKEditor set. --}}
        <div class="span-md flex flex-wrap gap-3 not-prose">
            @foreach ($buttons as $button)
                <x-button :link="$button->button" :type="(string) $button->buttonType" :tracker-event="$button->trackerEvent" />
            @endforeach
        </div>
    @else
        {{-- The styling when called from any other component or template. --}}
        <div @class(['flex flex-wrap gap-3', $class])>
            @foreach ($buttons as $button)
                <x-button :link="$button->button" :type="(string) $button->buttonType" :tracker-event="$button->trackerEvent" class="" />
            @endforeach
        </div>
    @endif
@endif
<!-- End: /components/buttons.blade.php -->
