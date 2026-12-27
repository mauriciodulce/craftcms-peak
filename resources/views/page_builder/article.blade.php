{{--
    @name Article
    @desc The article page builder block. It extends the prose typography partial.
    @set page.page_builder.article
    @param block The `article` block entry. Its CKEditor field is rendered chunk by chunk: text as `<x-text>`, nested entries with the component named after their entry type.
--}}
<!-- /page_builder/article.blade.php -->
@component('page_builder.block')
    <article class="contents prose stack-8">
        @foreach ($block->article?->getChunks() ?? [] as $chunk)
            @if ($chunk->getType() === 'markup')
                <x-text :text="$chunk" />
            @elseif (($set = $chunk->getEntry()) && view()->exists('components.' . \Illuminate\Support\Str::kebab($set->getType()->handle)))
                <x-dynamic-component :component="\Illuminate\Support\Str::kebab($set->getType()->handle)" :set="$set" />
            @endif
        @endforeach
    </article>
@endcomponent
<!-- End: /page_builder/article.blade.php -->
