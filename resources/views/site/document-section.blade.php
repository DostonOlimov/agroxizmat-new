<x-layouts.site :title="$section->title" :description="$section->description">
    <div class="max-w-4xl">
        <p><a class="text-green-800 hover:underline" href="{{ route('documents') }}">{{ __('site.documents') }}</a></p>
        <h1 class="mt-1 text-2xl font-semibold">{{ $section->title }}</h1>
        @if ($section->description)
            <p class="mt-2 whitespace-pre-line text-stone-600">{{ $section->description }}</p>
        @endif
        @if ($open->isNotEmpty())
            <x-document-list class="mt-6" :documents="$open" />
        @elseif (! $section->description)
            <p class="mt-6 text-stone-600">{{ __('site.empty') }}</p>
        @endif
        @if ($closed->isNotEmpty())
            <h2 class="mt-10 text-xl font-semibold">{{ __('site.archive') }}</h2>
            <x-document-list class="mt-4" :documents="$closed" />
        @endif
    </div>
</x-layouts.site>
