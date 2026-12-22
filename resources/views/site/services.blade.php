<x-layouts.site :title="__('site.services')">
    <h1 class="text-2xl font-semibold">{{ __('site.services') }}</h1>
    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        @forelse ($services as $service)
            <a class="block rounded-lg border border-stone-200 bg-white p-5 hover:border-green-800" href="{{ route('content', $service->slug) }}">
                <h2 class="text-lg font-semibold text-green-800">{{ $service->title }}</h2>
                @if ($service->summary)
                    <p class="mt-2 text-stone-600">{{ $service->summary }}</p>
                @endif
            </a>
        @empty
            <p class="text-stone-600">{{ __('site.empty') }}</p>
        @endforelse
    </div>
    @if ($links->isNotEmpty())
        <h2 class="mt-10 text-xl font-semibold">{{ __('site.useful') }}</h2>
        <ul class="mt-3 divide-y divide-stone-200 rounded-lg border border-stone-200 bg-white">
            @foreach ($links as $link)
                <li><a class="block px-5 py-3 hover:bg-stone-50 hover:text-green-800" href="{{ route('content', $link->slug) }}">{{ $link->title }}</a></li>
            @endforeach
        </ul>
    @endif
</x-layouts.site>
