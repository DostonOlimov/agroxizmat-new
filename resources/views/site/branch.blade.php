<x-layouts.site :title="$branch->name">
    <x-slot:header><x-page-header :title="$branch->name" :parent="__('site.branches')" :parent-url="route('branches')" /></x-slot:header>
    <div class="grid gap-10 lg:grid-cols-3">
        <div class="space-y-8 lg:col-span-2">
            <div>
                <x-contact-list class="text-lg" :phone="$branch->phone" :email="$branch->email" :rows="[__('site.address_label') => $branch->address, __('site.hours') => $branch->working_hours]" />
                @if ($mapUrl = $branch->mapUrl())
                    <p class="mt-5"><a class="button" href="{{ $mapUrl }}" target="_blank" rel="noopener"><x-heroicon-o-map-pin class="size-5" aria-hidden="true" />{{ __('site.show_on_map') }}</a></p>
                @endif
            </div>
            @foreach ($employees as $employee)
                <x-employee-card :employee="$employee" />
            @endforeach
            @if ($building = $branch->getFirstMediaUrl('building', 'card'))
                <img src="{{ $building }}" alt="{{ $branch->name }}" loading="lazy" class="max-w-full rounded-lg">
            @endif
            <section>
                <h2 class="text-xl font-semibold">{{ __('site.branch_tasks_title') }}</h2>
                <ul class="mt-3 list-disc space-y-2 pl-6">
                    @foreach (__('site.branch_tasks') as $task)
                        <li>{{ $task }}</li>
                    @endforeach
                </ul>
            </section>
        </div>
        <aside>
            <x-region-map :branches="$branches" :active="$branch" />
            <x-branch-list class="mt-6" :branches="$branches" :active="$branch" />
        </aside>
    </div>
</x-layouts.site>
