@props(['post'])
<article class="overflow-hidden rounded-lg border border-stone-200 bg-white">
    <a href="{{ route('content', $post->slug) }}" class="group block">
        @if ($cover = $post->getFirstMediaUrl('cover', 'card'))
            <img src="{{ $cover }}" alt="" loading="lazy" class="aspect-video w-full object-cover">
        @endif
        <div class="p-4">
            <time class="text-sm text-stone-500" datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('d.m.Y') }}</time>
            <h3 class="mt-1 font-semibold group-hover:text-green-800 group-hover:underline">{{ $post->title }}</h3>
        </div>
    </a>
</article>
