<x-layouts.site :title="$title">
    <x-slot:header><x-page-header :title="$title" /></x-slot:header>
    <div class="grid gap-10 lg:grid-cols-[minmax(0,1fr)_19rem]">
        <div class="grid min-w-0 content-start gap-6 sm:grid-cols-2">
            @forelse ($employees as $employee)
                @if ($employee->is_leader && ! $loop->first)
                    <x-employee-card :employee="$employee" variant="stacked" />
                @else
                    <x-employee-card :employee="$employee" :variant="$employee->is_leader ? 'featured' : 'row'" class="sm:col-span-2" />
                @endif
            @empty
                <p class="text-stone-600">{{ __('site.empty') }}</p>
            @endforelse
        </div>
        <aside><x-section-nav /></aside>
    </div>
</x-layouts.site>
