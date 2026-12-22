{{--
    @name Table
    @desc The table component for sizeable content tables.
    @set page.article.table
    @param set The `table` entry (size, header toggles, table and caption).
--}}
@props(['set'])

@php
    $rows = \App\Support\Table::rows((string) $set->tableContent);
    $headerClass = 'px-3 py-3 text-xs font-bold tracking-wider text-left text-white uppercase border-b xl:px-6 border-neutral bg-neutral';
@endphp

<!-- /components/table.blade.php -->
<div @class(['overflow-auto not-prose', \App\Support\Fluid::span($set->size)])>
    <table class="w-full bg-light border-collapse min-w-[580px] sm:min-w-none">
        @foreach ($rows as $row)
            @if ($loop->first && $set->firstRowHeaders)
                <thead>
                    <tr>
                        @foreach ($row as $cell)
                            <th class="{{ $headerClass }}">{!! $cell !!}</th>
                        @endforeach
                    </tr>
                </thead>
            @endif

            @if ($loop->first)
                <tbody>
            @endif

            @if (! $loop->first || ! $set->firstRowHeaders)
                <tr>
                    @foreach ($row as $cell)
                        @if ($loop->first && $set->firstColumnHeaders)
                            <th class="{{ $headerClass }}">{!! $cell !!}</th>
                        @else
                            <td class="px-3 py-3 text-sm border-b xl:px-6 border-neutral text-neutral align-top ">{!! $cell !!}</td>
                        @endif
                    @endforeach
                </tr>
            @endif

            @if ($loop->last)
                </tbody>
            @endif
        @endforeach
    </table>

    @if (filled($set->caption))
        <span class="caption">{{ $set->caption }}</span>
    @endif
</div>
<!-- End: /components/table.blade.php -->
