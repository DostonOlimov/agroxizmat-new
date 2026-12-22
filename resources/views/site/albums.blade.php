<x-layouts.site :title="__('site.albums')">
    <x-slot:header><x-page-header :title="__('site.albums')" /></x-slot:header>
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($albums as $album)
            <a class="block overflow-hidden rounded-lg border border-stone-200 bg-white transition-shadow hover:border-green-700 hover:shadow-md" href="{{ route('album', $album->id) }}">
                <img src="{{ $album->getFirstMediaUrl('photos', 'thumb') }}" alt="" loading="lazy" class="aspect-3/2 w-full object-cover">
                <span class="block p-4">
                    <span class="block leading-snug font-semibold">{{ $album->title }}</span>
                    <span class="text-sm text-stone-600">{{ __('site.photos', ['count' => $album->media->count()]) }}</span>
                </span>
            </a>
        @empty
            <p class="text-stone-600">{{ __('site.empty') }}</p>
        @endforelse
    </div>
</x-layouts.site>
