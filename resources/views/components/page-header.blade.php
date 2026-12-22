@props(['title', 'parent' => null, 'parentUrl' => null])
<div class="border-b-4 border-gold-500 bg-green-950 text-green-100">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:py-10">
        <nav aria-label="{{ __('site.breadcrumbs') }}">
            <ol class="flex flex-wrap items-center gap-x-2 gap-y-1 text-sm">
                <li><a class="text-gold-400 hover:underline" href="{{ route('home') }}">{{ __('site.home') }}</a></li>
                @if ($parent)
                    <li class="flex items-center gap-2">
                        <x-heroicon-o-chevron-right class="size-3.5 text-green-200" aria-hidden="true" />
                        <a class="text-gold-400 hover:underline" href="{{ $parentUrl }}">{{ $parent }}</a>
                    </li>
                @endif
            </ol>
        </nav>
        <h1 class="mt-3 max-w-4xl text-3xl leading-tight font-semibold [overflow-wrap:anywhere] sm:text-4xl">{{ $title }}</h1>
        {{ $slot }}
    </div>
</div>
