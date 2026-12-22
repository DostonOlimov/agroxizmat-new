<x-layouts.site :title="__('site.branches')">
    <h1 class="text-2xl font-semibold">{{ __('site.branches') }}</h1>
    <x-region-map :branches="$branches" class="mx-auto mt-6 max-w-3xl" />
    <div class="mt-8 grid gap-6 md:grid-cols-2">
        @forelse ($branches as $branch)
            <article class="rounded-lg border border-stone-200 bg-white p-5">
                <h2 class="text-lg font-semibold"><a class="hover:text-green-800 hover:underline" href="{{ route('content', $branch->slug) }}">{{ $branch->name }}</a></h2>
                <x-contact-list class="mt-3" :phone="$branch->phone" :email="$branch->email" :rows="[__('site.address_label') => $branch->address]" />
            </article>
        @empty
            <p class="text-stone-600">{{ __('site.empty') }}</p>
        @endforelse
    </div>
</x-layouts.site>
