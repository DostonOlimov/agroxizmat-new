@props(['post', 'featured' => false])
<article {{ $attributes->class(['overflow-hidden rounded-xl border border-stone-200', 'bg-white' => ! $featured, 'bg-green-950 text-green-100 sm:col-span-2 lg:row-span-2' => $featured]) }}>
    <a href="{{ route('content', $post->slug) }}" class="group flex h-full flex-col">
        @if ($cover = $post->getFirstMediaUrl('cover', 'card'))
            <div @class(['overflow-hidden bg-stone-100', 'aspect-video' => ! $featured, 'aspect-video lg:aspect-auto lg:min-h-0 lg:flex-1 lg:basis-0' => $featured])>
                <img src="{{ $cover }}" alt="" loading="lazy" class="size-full object-cover transition-transform duration-300 motion-safe:group-hover:scale-[1.03]">
            </div>
        @endif
        <div @class(['p-5', 'sm:p-6' => $featured])>
            <time @class(['text-sm font-medium', 'text-gold-700' => ! $featured, 'text-gold-400' => $featured]) datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('d.m.Y') }}</time>
            <h3 @class(['mt-1.5 leading-snug font-semibold', 'line-clamp-3 group-hover:text-green-800' => ! $featured, 'text-xl group-hover:text-gold-400 sm:text-2xl' => $featured])>{{ $post->title }}</h3>
        </div>
    </a>
</article>
