@props(['phone' => null, 'email' => null, 'rows' => []])
<dl {{ $attributes->merge(['class' => 'space-y-1.5']) }}>
    @foreach (array_filter($rows) as $label => $value)
        <div><dt class="inline text-stone-600">{{ $label }}:</dt> <dd class="inline">{{ $value }}</dd></div>
    @endforeach
    @if ($phone)
        <div><dt class="inline text-stone-600">{{ __('site.phone') }}:</dt> <dd class="inline"><a class="font-medium text-green-800 hover:underline" href="tel:{{ preg_replace('/[^+\d]/', '', $phone) }}">{{ $phone }}</a></dd></div>
    @endif
    @if ($email)
        <div><dt class="inline text-stone-600">{{ __('site.email') }}:</dt> <dd class="inline [overflow-wrap:anywhere]"><a class="font-medium text-green-800 hover:underline" href="mailto:{{ $email }}">{{ $email }}</a></dd></div>
    @endif
</dl>
