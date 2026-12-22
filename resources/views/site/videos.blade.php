<x-layouts.site :title="__('site.videos')">
    <x-slot:header><x-page-header :title="__('site.videos')" /></x-slot:header>
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($videos as $video)
            <a class="block overflow-hidden rounded-lg border border-stone-200 bg-white transition-shadow hover:border-green-700 hover:shadow-md" href="{{ $video->url }}" rel="noopener">
                @if ($cover = $video->getFirstMediaUrl('cover', 'card'))
                    <img src="{{ $cover }}" alt="" loading="lazy" class="aspect-3/2 w-full object-cover">
                @endif
                <span class="block p-4">
                    <span class="block leading-snug font-semibold">{{ $video->title }}</span>
                    <span class="text-sm text-stone-600">YouTube</span>
                </span>
            </a>
        @empty
            <p class="text-stone-600">{{ __('site.empty') }}</p>
        @endforelse
    </div>
</x-layouts.site>
