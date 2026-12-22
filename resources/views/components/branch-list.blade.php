@props(['branches', 'active' => null])
<ul {{ $attributes->merge(['class' => 'grid gap-x-6 gap-y-1 sm:grid-cols-2 lg:grid-cols-1']) }}>
    @foreach ($branches as $item)
        <li>
            <a href="{{ route('content', $item->slug) }}" @if ($active?->is($item)) aria-current="page" @endif @class(['hover:text-green-800 hover:underline', 'font-semibold text-green-800' => $active?->is($item)])>{{ $item->name }}</a>
        </li>
    @endforeach
</ul>
