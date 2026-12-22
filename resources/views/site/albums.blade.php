<x-layouts.site :title="__('site.albums')">
    <h1 class="text-2xl font-semibold">{{ __('site.albums') }}</h1>
    <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($albums as $album)
            <a class="block overflow-hidden rounded-lg border border-stone-200 bg-white hover:border-green-800" href="{{ route('album', $album->id) }}">
                <img src="{{ $album->getFirstMediaUrl('photos', 'thumb') }}" alt="" loading="lazy" class="aspect-3/2 w-full object-cover">
                <span class="block p-4">
                    <span class="block font-medium">{{ $album->title }}</span>
                    <span class="text-sm text-stone-600">{{ __('site.photos', ['count' => $album->media->count()]) }}</span>
                </span>
            </a>
        @empty
            <p class="text-stone-600">{{ __('site.empty') }}</p>
        @endforelse
    </div>
</x-layouts.site>
