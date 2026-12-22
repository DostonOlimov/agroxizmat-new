{{-- Joriy sahifa kirgan asosiy menyu bo'limining qolgan sahifalari. --}}
@php
    use App\Enums\MenuLocation;
    use App\Models\MenuItem;

    $section = MenuItem::tree(MenuLocation::Main)
        ->first(fn (MenuItem $item): bool => $item->children->contains(fn (MenuItem $child): bool => $child->href() === url()->current()));
@endphp
@if ($section)
    <nav aria-label="{{ $section->label }}" {{ $attributes->merge(['class' => 'overflow-hidden rounded-xl border border-stone-200 bg-white']) }}>
        <p class="bg-green-950 px-5 py-4 font-semibold text-gold-400 dark:border-b dark:border-stone-200">{{ $section->label }}</p>
        <ul class="py-2">
            @foreach ($section->children as $child)
                @php($isCurrent = $child->href() === url()->current())
                <li>
                    <a href="{{ $child->href() }}" @if ($isCurrent) aria-current="page" @endif @class(['block border-l-4 px-4 py-2 text-[0.9375rem] leading-snug hover:bg-green-50 hover:text-green-800', 'border-gold-500 bg-green-50 font-semibold text-green-800' => $isCurrent, 'border-transparent' => ! $isCurrent])>{{ $child->label }}</a>
                </li>
            @endforeach
        </ul>
    </nav>
@endif
