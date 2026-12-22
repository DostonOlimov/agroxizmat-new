<x-layouts.site :title="$entry->title">
    <article class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-semibold leading-tight">{{ $entry->title }}</h1>
        @if ($entry instanceof App\Models\Post)
            <time class="mt-2 block text-sm text-stone-500" datetime="{{ $entry->published_at->toDateString() }}">{{ $entry->published_at->format('d.m.Y') }}</time>
            @if ($cover = $entry->getFirstMediaUrl('cover'))
                <img src="{{ $cover }}" alt="" class="mt-6 w-full rounded-lg">
            @endif
        @endif
        {{-- Matn HTML ko'rinishida saqlanadi, chiqarishdan oldin albatta tozalanadi. --}}
        <div class="rich-text mt-6">{!! Str::sanitizeHtml((string) $entry->content) !!}</div>
    </article>
</x-layouts.site>
