{{--
    @name Pull quote
    @desc The pull quote component. A pull quote with an optional author.
    @set page.article.pull_quote
    @param set The `pullQuote` entry (size, quote and author).
--}}
@props(['set'])

<!-- /components/pull-quote.blade.php -->
<figure @class(['not-prose', \App\Support\Fluid::span($set->size)])>
    <blockquote class="p-0 m-0 text-xl font-bold leading-snug text-neutral">
        <span class="text-primary">&OpenCurlyDoubleQuote;</span>{!! nl2br(\CraftCms\Cms\Support\Html::widont(e($set->quote))) !!}<span class="text-primary">&CloseCurlyDoubleQuote;</span>
    </blockquote>
    @if (filled($set->quoteAuthor))
        <figcaption class="block mt-4 font-bold text-neutral">
            <span class="text-primary">- </span>{{ $set->quoteAuthor }}
        </figcaption>
    @endif
</figure>
<!-- End: /components/pull-quote.blade.php -->
