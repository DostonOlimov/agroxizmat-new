<x-layouts.site :title="$section->title" :description="$section->description">
    <x-slot:header><x-page-header :title="$section->title" :parent="__('site.documents')" :parent-url="route('documents')" /></x-slot:header>
    <div class="grid gap-10 lg:grid-cols-[minmax(0,1fr)_19rem]">
        <div class="min-w-0">
        @if ($section->description)
            <p class="mb-6 whitespace-pre-line text-stone-600">{{ $section->description }}</p>
        @endif
        @if ($open->isNotEmpty())
            <x-document-list :documents="$open" />
        @elseif (! $section->description)
            <p class="text-stone-600">{{ __('site.empty') }}</p>
        @endif
        @if ($closed->isNotEmpty())
            <h2 class="mt-10 text-xl font-semibold">{{ __('site.archive') }}</h2>
            <x-document-list class="mt-4" :documents="$closed" />
        @endif
        </div>
        <aside><x-section-nav /></aside>
    </div>
</x-layouts.site>
