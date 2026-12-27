{{--
    @name Cards
    @desc The Cards page builder block.
    @set page.page_builder.cards
    @param block The `cards` block entry (heading and cards).
--}}
@props(['block'])

@use('MauricioDulce\PeakTools\Support\Button')

@php
    $cards = $block->cards->eagerly()->all();
    $total = count($cards);
@endphp

<!-- /components/page-builder/cards.blade.php -->
<x-page-builder.block class="gap-y-8">
    @if (filled($block->heading))
        <header class="span-content grid md:grid-cols-12 gap-fluid-grid-gap">
            <h2 class="md:col-start-3 md:col-span-8 text-center">{{ $block->heading }}</h2>
        </header>
    @endif

    <ul class="span-content grid md:grid-cols-12 gap-fluid-grid-gap">
        @foreach ($cards as $card)
            <li
                @class([
                    'flex flex-col stack-4 justify-between items-start p-6 border border-neutral/10 shadow-lg rounded',
                    match (true) {
                        $total === 1 => 'md:col-span-8 md:col-start-3',
                        $total === 2 => 'md:col-span-6',
                        default => 'md:col-span-8 md:col-start-3 lg:col-span-4 lg:col-start-0',
                    },
                ])
            >
                <div class="stack-2">
                    @if (filled($card->button?->getUrl()))
                        <a class="group " {{ Button::attributes($card->button, trackerEvent: $card->trackerEvent) }} aria-hidden="true" tabindex="-1">
                            <h3 class="group-hover:underline">{{ $card->heading }}</h3>
                        </a>
                        <h3 class="sr-only">{{ $card->heading }}</h3>
                    @else
                        <h3>{{ $card->heading }}</h3>
                    @endif

                    @if (filled($card->text))
                        <p>{{ $card->text }}</p>
                    @endif
                </div>

                @if ($card->button)
                    <x-button :link="$card->button" :type="(string) $card->buttonType" :tracker-event="$card->trackerEvent" />
                @endif
            </li>
        @endforeach
    </ul>
</x-page-builder.block>
<!-- End: /components/page-builder/cards.blade.php -->
