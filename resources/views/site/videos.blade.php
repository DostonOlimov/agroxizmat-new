<x-layouts.site :title="__('site.videos')">
    <h1 class="text-2xl font-semibold">{{ __('site.videos') }}</h1>
    <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($videos as $video)
            <a class="block overflow-hidden rounded-lg border border-stone-200 bg-white hover:border-green-800" href="{{ $video->url }}" rel="noopener">
                @if ($cover = $video->getFirstMediaUrl('cover', 'card'))
                    <img src="{{ $cover }}" alt="" loading="lazy" class="aspect-3/2 w-full object-cover">
                @endif
                <span class="block p-4">
                    <span class="block font-medium">{{ $video->title }}</span>
                    <span class="text-sm text-stone-600">YouTube</span>
                </span>
            </a>
        @empty
            <p class="text-stone-600">{{ __('site.empty') }}</p>
        @endforelse
    </div>
</x-layouts.site>
