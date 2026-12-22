<x-layouts.site :title="__('site.leadership')">
    <h1 class="text-2xl font-semibold">{{ __('site.leadership') }}</h1>
    <div class="mt-6 max-w-3xl space-y-6">
        @forelse ($employees as $employee)
            <x-employee-card :employee="$employee" />
        @empty
            <p class="text-stone-600">{{ __('site.empty') }}</p>
        @endforelse
    </div>
</x-layouts.site>
