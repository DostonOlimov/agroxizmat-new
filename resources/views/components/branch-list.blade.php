@props(['branches', 'active' => null])
<ul {{ $attributes->merge(['class' => 'grid gap-x-2 rounded-xl border border-stone-200 bg-white p-2 sm:grid-cols-2 lg:grid-cols-1']) }}>
    @foreach ($branches as $item)
        <li>
            <a href="{{ route('content', $item->slug) }}" data-branch="{{ $item->slug }}" @if ($active?->is($item)) aria-current="page" @endif @class([
                'group flex items-center gap-3 rounded-lg px-3 py-2 font-medium transition-colors hover:bg-gold-400 hover:text-green-950 data-active:bg-gold-400 data-active:text-green-950',
                'bg-green-950 text-gold-400' => $active?->is($item),
            ])>
                <x-heroicon-o-map-pin class="size-5 shrink-0 group-hover:text-green-950 group-data-active:text-green-950 {{ $active?->is($item) ? 'text-gold-400' : 'text-gold-700' }}" aria-hidden="true" />
                {{ $item->name }}
                <x-heroicon-o-arrow-right class="ml-auto size-4 shrink-0 opacity-0 transition-opacity group-hover:opacity-100 group-data-active:opacity-100" aria-hidden="true" />
            </a>
        </li>
    @endforeach
</ul>
