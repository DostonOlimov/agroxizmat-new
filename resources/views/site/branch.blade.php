@php
    $contacts = array_filter([
        ['map-pin', __('site.address_label'), $branch->address, null],
        ['clock', __('site.hours'), $branch->working_hours, null],
        ['phone', __('site.phone'), $branch->phone, 'tel:'.preg_replace('/[^+\d]/', '', (string) $branch->phone)],
        ['envelope', __('site.email'), $branch->email, 'mailto:'.$branch->email],
    ], fn (array $contact): bool => filled($contact[2]));
@endphp
<x-layouts.site :title="$branch->name">
    <x-slot:header><x-page-header :title="$branch->name" :parent="__('site.branches')" :parent-url="route('branches')" /></x-slot:header>
    <div class="space-y-12 sm:space-y-16">
        <div class="grid overflow-hidden rounded-xl border border-green-950 bg-green-950 text-green-100 lg:grid-cols-[minmax(0,7fr)_minmax(0,5fr)] dark:border-stone-200">
            <div class="relative aspect-3/2 lg:aspect-auto lg:min-h-110">
                <img src="{{ $branch->coverUrl() }}" alt="{{ $branch->hasMedia('building') ? $branch->name : '' }}" class="absolute inset-0 size-full object-cover">
            </div>
            <div class="flex flex-col justify-center border-t-4 border-gold-500 p-5 sm:p-8 lg:border-t-0 lg:border-l-4">
                <dl class="space-y-5">
                    @foreach ($contacts as [$icon, $label, $value, $href])
                        <div class="flex items-start gap-4">
                            <span class="grid size-11 shrink-0 place-items-center rounded-lg bg-[#fff2] text-gold-400"><x-dynamic-component :component="'heroicon-o-'.$icon" class="size-5" aria-hidden="true" /></span>
                            <div class="min-w-0">
                                <dt class="text-sm text-green-200">{{ $label }}</dt>
                                <dd class="text-lg leading-snug font-medium [overflow-wrap:anywhere]">
                                    @if ($href)
                                        <a class="hover:text-gold-400" href="{{ $href }}">{{ $value }}</a>
                                    @else
                                        {{ $value }}
                                    @endif
                                </dd>
                            </div>
                        </div>
                    @endforeach
                </dl>
                @if ($mapUrl = $branch->mapUrl())
                    <p class="mt-7"><a class="button button-gold" href="{{ $mapUrl }}" target="_blank" rel="noopener"><x-heroicon-o-map class="size-5" aria-hidden="true" />{{ __('site.show_on_map') }}</a></p>
                @endif
            </div>
        </div>

        <div @class(['grid gap-8', 'lg:grid-cols-3' => $employees->isNotEmpty()])>
            @if ($employees->isNotEmpty())
                <div class="grid content-start gap-4 sm:max-lg:grid-cols-2">
                    @foreach ($employees as $employee)
                        <x-employee-card :employee="$employee" variant="portrait" />
                    @endforeach
                </div>
            @endif
            <section class="flex flex-col lg:col-span-2">
                <x-section-heading :title="__('site.branch_tasks_title')" />
                <ul class="mt-6 grid grow gap-4 sm:grid-cols-2 lg:auto-rows-fr">
                    @foreach (__('site.branch_tasks') as $task)
                        <li class="flex gap-3 rounded-xl border border-stone-200 bg-white p-5 leading-snug">
                            <x-heroicon-o-check-circle class="size-6 shrink-0 text-gold-700" aria-hidden="true" />
                            <span class="min-w-0 [overflow-wrap:anywhere]">{{ Str::ucfirst($task) }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>
        </div>

        <section>
            <x-section-heading :title="__('site.branches')" />
            <div class="mt-6 grid items-center gap-6 rounded-xl border border-green-950 bg-green-950 p-5 sm:p-8 lg:grid-cols-2 lg:gap-10 dark:border-stone-200">
                <x-region-map :branches="$branches" :active="$branch" on-dark />
                <x-branch-list :branches="$branches" :active="$branch" />
            </div>
        </section>
    </div>
</x-layouts.site>
