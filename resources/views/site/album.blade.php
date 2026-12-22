<x-layouts.site :title="$album->title">
    <p><a class="text-green-800 hover:underline" href="{{ route('albums') }}">{{ __('site.albums') }}</a></p>
    <h1 class="mt-1 text-2xl font-semibold">{{ $album->title }}</h1>
    <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
        @foreach ($album->getMedia('photos') as $photo)
            <a href="{{ $photo->getUrl() }}">
                <img src="{{ $photo->getUrl('thumb') }}" alt="{{ $album->title }}, {{ $loop->iteration }}" loading="lazy" class="aspect-3/2 w-full rounded object-cover">
            </a>
        @endforeach
    </div>
</x-layouts.site>
