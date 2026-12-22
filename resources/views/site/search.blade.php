<x-layouts.site :title="__('site.search')">
    <x-slot:header><x-page-header :title="__('site.search').($query !== '' ? ": {$query}" : '')" /></x-slot:header>
    <div class="*:first:mt-0">
    @if ($tooShort)
        <p class="mt-6 text-stone-600">{{ __('site.search_short') }}</p>
    @elseif ($pages->isEmpty() && $documents->isEmpty() && $posts->total() === 0)
        <p class="mt-6 text-stone-600">{{ __('site.search_empty', ['query' => $query]) }}</p>
    @else
        @if ($pages->isNotEmpty())
            <h2 class="mt-10 text-xl font-semibold">{{ __('site.pages') }}</h2>
            <ul class="mt-3 divide-y divide-stone-200 rounded-lg border border-stone-200 bg-white">
                @foreach ($pages as $page)
                    <li><a class="block px-5 py-3 hover:bg-green-50 hover:text-green-800" href="{{ $page['url'] }}">{{ $page['title'] }}</a></li>
                @endforeach
            </ul>
        @endif
        @if ($documents->isNotEmpty())
            <h2 class="mt-10 text-xl font-semibold">{{ __('site.documents') }}</h2>
            <ul class="mt-3 divide-y divide-stone-200 rounded-lg border border-stone-200 bg-white">
                @foreach ($documents as $document)
                    <li>
                        <a class="block px-5 py-3 hover:bg-green-50 hover:text-green-800" href="{{ $document->href() ?? route('content', $document->section->slug) }}">
                            {{ $document->title }}
                            <span class="block text-sm text-stone-500">{{ $document->section->title }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
        @if ($posts->total() > 0)
            <h2 class="mt-10 text-xl font-semibold">{{ __('site.news') }}</h2>
            <div class="mt-3 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <x-post-card :post="$post" />
                @endforeach
            </div>
            <div class="mt-8">{{ $posts->links() }}</div>
        @endif
    @endif
    </div>
</x-layouts.site>
