<x-layouts.site :title="$title">
    <h1 class="text-2xl font-semibold">{{ $title }}</h1>
    @if ($description)
        <p class="mt-2 text-stone-600">{{ $description }}</p>
    @endif
    <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($posts as $post)
            <x-post-card :post="$post" />
        @empty
            <p class="text-stone-600">{{ __('site.empty') }}</p>
        @endforelse
    </div>
    <div class="mt-8">{{ $posts->links() }}</div>
</x-layouts.site>
