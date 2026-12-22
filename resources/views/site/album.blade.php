<x-layouts.site :title="$album->title">
    <x-slot:header><x-page-header :title="$album->title" :parent="__('site.albums')" :parent-url="route('albums')" /></x-slot:header>
    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
        @foreach ($album->getMedia('photos') as $photo)
            <a href="{{ $photo->getUrl() }}">
                <img src="{{ $photo->getUrl('thumb') }}" alt="{{ $album->title }}, {{ $loop->iteration }}" loading="lazy" class="aspect-3/2 w-full rounded-lg object-cover transition-opacity hover:opacity-90">
            </a>
        @endforeach
    </div>
</x-layouts.site>
