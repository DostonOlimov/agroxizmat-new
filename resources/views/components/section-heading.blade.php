@props(['title', 'href' => null, 'link' => null])
<div {{ $attributes->merge(['class' => 'flex flex-wrap items-baseline justify-between gap-x-6 gap-y-2']) }}>
    <h2 class="text-2xl font-semibold sm:text-3xl">{{ $title }}</h2>
    @if ($href)
        <a class="group inline-flex items-center gap-2 font-medium text-green-800 hover:underline" href="{{ $href }}">
            {{ $link }}
            <x-heroicon-o-arrow-right class="size-4 transition-transform group-hover:translate-x-0.5" aria-hidden="true" />
        </a>
    @endif
</div>
