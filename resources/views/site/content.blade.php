@php
    $isPost = $entry instanceof App\Models\Post;
    // Matn HTML ko'rinishida saqlanadi, chiqarishdan oldin albatta tozalanadi.
    $content = Str::sanitizeHtml((string) $entry->content);
@endphp
<x-layouts.site :title="$entry->title" :description="$content" :image="$isPost ? $entry->getFirstMediaUrl('cover', 'card') : null" :type="$isPost ? 'article' : 'website'">
    <article class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-semibold leading-tight">{{ $entry->title }}</h1>
        @if ($isPost)
            <time class="mt-2 block text-sm text-stone-500" datetime="{{ $entry->published_at->toDateString() }}">{{ $entry->published_at->format('d.m.Y') }}</time>
            @php($cover = $entry->getFirstMedia('cover'))
            {{-- Eski yangiliklarda muqova matn ichida ham takrorlanadi. --}}
            @if ($cover && ! str_contains($content, pathinfo($cover->file_name, PATHINFO_FILENAME)))
                <img src="{{ $cover->getUrl() }}" alt="" class="mt-6 w-full rounded-lg">
            @endif
        @endif
        <div class="rich-text mt-6">{!! $content !!}</div>
    </article>
</x-layouts.site>
