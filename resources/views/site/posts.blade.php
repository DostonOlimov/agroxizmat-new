<x-layouts.site :title="$title">
    <x-slot:header>
        <x-page-header :title="$title">
            @if ($description)
                <p class="mt-3 max-w-3xl text-green-200">{{ $description }}</p>
            @endif
        </x-page-header>
    </x-slot:header>
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($posts as $post)
            <x-post-card :post="$post" />
        @empty
            <p class="text-stone-600">{{ __('site.empty') }}</p>
        @endforelse
    </div>
    <div class="mt-10">{{ $posts->links() }}</div>
</x-layouts.site>
