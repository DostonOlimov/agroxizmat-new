@php
    $isPost = $entry instanceof App\Models\Post;
    // Matn HTML ko'rinishida saqlanadi, chiqarishdan oldin albatta tozalanadi.
    $content = Str::sanitizeHtml((string) $entry->content);
@endphp
<x-layouts.site :title="$entry->title" :description="$content" :image="$isPost ? $entry->getFirstMediaUrl('cover', 'card') : null" :type="$isPost ? 'article' : 'website'">
    <x-slot:header>
        <x-page-header :title="$entry->title" :parent="$isPost ? __('site.news') : null" :parent-url="route('news')">
            @if ($isPost)
                <time class="mt-3 block text-green-200" datetime="{{ $entry->published_at->toDateString() }}">{{ $entry->published_at->format('d.m.Y') }}</time>
            @endif
        </x-page-header>
    </x-slot:header>
    <div class="grid gap-10 lg:grid-cols-[minmax(0,1fr)_19rem]">
        <article class="max-w-3xl min-w-0">
            @if ($isPost)
                @php($cover = $entry->getFirstMedia('cover'))
                {{-- Eski yangiliklarda muqova matn ichida ham takrorlanadi. --}}
                @if ($cover && ! str_contains($content, pathinfo($cover->file_name, PATHINFO_FILENAME)))
                    <img src="{{ $cover->getUrl() }}" alt="" class="mb-8 w-full rounded-lg">
                @endif
            @endif
            <div class="rich-text">{!! $content !!}</div>
        </article>
        <aside>
            @if ($latest->isNotEmpty())
                <h2 class="text-lg font-semibold">{{ __('site.latest_news') }}</h2>
                <ul class="mt-3 divide-y divide-stone-200 border-t border-stone-200">
                    @foreach ($latest as $post)
                        <li>
                            <a class="group block py-4" href="{{ route('content', $post->slug) }}">
                                <time class="text-sm font-medium text-gold-700" datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('d.m.Y') }}</time>
                                <span class="mt-1 block leading-snug font-medium group-hover:text-green-800">{{ $post->title }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @else
                <x-section-nav />
            @endif
        </aside>
    </div>
</x-layouts.site>
