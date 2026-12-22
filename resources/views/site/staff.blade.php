<x-layouts.site :title="$title">
    <x-slot:header><x-page-header :title="$title" /></x-slot:header>
    <div class="grid gap-10 lg:grid-cols-[minmax(0,1fr)_19rem]">
        <div class="min-w-0 space-y-6">
        @forelse ($employees as $employee)
            <x-employee-card :employee="$employee" />
        @empty
            <p class="text-stone-600">{{ __('site.empty') }}</p>
        @endforelse
        </div>
        <aside><x-section-nav /></aside>
    </div>
</x-layouts.site>
