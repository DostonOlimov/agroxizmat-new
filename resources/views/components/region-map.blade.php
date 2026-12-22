@props(['branches', 'active' => null, 'onDark' => false])
@php($byRegion = $branches->keyBy(fn ($branch) => $branch->region->value))
{{-- Xarita ko'rish uchun: klaviatura va ekran o'qigichlar yonidagi ro'yxatdan foydalanadi. --}}
<svg viewBox="0 0 790 516" aria-hidden="true" {{ $attributes->merge(['class' => 'h-auto w-full '.($onDark ? 'stroke-green-950' : 'stroke-white')]) }}>
    @foreach (App\Support\RegionMap::regions() as $region)
        @if ($branch = $byRegion->get($region['code']))
            <a href="{{ route('content', $branch->slug) }}" tabindex="-1" class="group outline-none" data-region="{{ $branch->slug }}">
                <title>{{ $branch->name }}</title>
                <path d="{{ $region['d'] }}" @class([
                    'transition-colors group-data-active:fill-gold-400 hover:fill-gold-400',
                    $onDark ? 'fill-gold-400' : 'fill-green-800' => $active?->is($branch),
                    'fill-green-500' => ! $active?->is($branch),
                ]) />
            </a>
        @else
            <path d="{{ $region['d'] }}" class="{{ $region['code'] === 'UZ-AS' ? 'fill-sky-200' : 'fill-stone-300' }}" />
        @endif
    @endforeach
</svg>
