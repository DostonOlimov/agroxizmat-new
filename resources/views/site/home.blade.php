<x-layouts.site>
    <div class="flex flex-wrap items-baseline justify-between gap-4">
        <h1 class="text-2xl font-semibold">{{ __('site.latest_news') }}</h1>
        <a class="text-green-800 hover:underline" href="{{ route('news') }}">{{ __('site.all_news') }}</a>
    </div>
    <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($posts as $post)
            <x-post-card :post="$post" />
        @empty
            <p class="text-stone-600">{{ __('site.empty') }}</p>
        @endforelse
    </div>
    @if ($branches->isNotEmpty())
        <section class="mt-14">
            <h2 class="text-2xl font-semibold"><a class="hover:text-green-800 hover:underline" href="{{ route('branches') }}">{{ __('site.branches') }}</a></h2>
            <div class="mt-6 grid items-center gap-8 lg:grid-cols-3">
                <x-region-map :branches="$branches" class="lg:col-span-2" />
                <x-branch-list :branches="$branches" />
            </div>
        </section>
    @endif
</x-layouts.site>
