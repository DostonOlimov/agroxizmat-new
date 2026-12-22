<x-layouts.site :title="__('site.map')">
    <x-slot:header><x-page-header :title="__('site.map')" /></x-slot:header>
    <div class="gap-10 sm:columns-2 lg:columns-3">
        @foreach ($menu as $item)
            <section class="mb-8 break-inside-avoid">
                <h2 class="text-lg font-semibold">
                    @if ($item->url === '#')
                        {{ $item->label }}
                    @else
                        <a class="text-green-800 hover:underline" href="{{ $item->href() }}">{{ $item->label }}</a>
                    @endif
                </h2>
                @if ($item->children->isNotEmpty())
                    <ul class="mt-2 space-y-1.5">
                        @foreach ($item->children as $child)
                            <li><a class="text-green-800 hover:underline" href="{{ $child->href() }}">{{ $child->label }}</a></li>
                        @endforeach
                    </ul>
                @endif
            </section>
        @endforeach
        @foreach ($groups as $group => $links)
            @if ($links->isNotEmpty())
                <section class="mb-8 break-inside-avoid">
                    <h2 class="text-lg font-semibold"><a class="text-green-800 hover:underline" href="{{ route($group) }}">{{ __("site.{$group}") }}</a></h2>
                    <ul class="mt-2 space-y-1.5">
                        @foreach ($links as $url => $title)
                            <li><a class="text-green-800 hover:underline" href="{{ $url }}">{{ $title }}</a></li>
                        @endforeach
                    </ul>
                </section>
            @endif
        @endforeach
    </div>
</x-layouts.site>
