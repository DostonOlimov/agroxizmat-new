@props(['name', 'label', 'type' => 'text', 'required' => false, 'hint' => null])
@php
    $error = $errors->first($name);
    $describedBy = trim(($hint ? "$name-hint " : '').($error ? "$name-error" : ''));
    $common = $attributes->merge([
        'id' => $name,
        'name' => $name,
        'required' => $required,
        'aria-invalid' => $error ? 'true' : null,
        'aria-describedby' => $describedBy ?: null,
        'class' => 'mt-1 block w-full rounded-md border bg-white px-3 py-2.5 '.($error ? 'border-red-700' : 'border-stone-400'),
    ]);
@endphp
<div>
    <label for="{{ $name }}" class="font-medium">{{ $label }}@if ($required)<span class="text-red-700" aria-hidden="true"> *</span>@endif</label>
    @if ($type === 'textarea')
        <textarea rows="7" {{ $common }}>{{ old($name) }}</textarea>
    @elseif ($type === 'file')
        <input type="file" {{ $common }}>
    @else
        <input type="{{ $type }}" value="{{ old($name) }}" {{ $common }}>
    @endif
    @if ($hint)
        <p id="{{ $name }}-hint" class="mt-1 text-sm text-stone-600">{{ $hint }}</p>
    @endif
    @if ($error)
        <p id="{{ $name }}-error" class="mt-1 text-sm text-red-700">{{ $error }}</p>
    @endif
</div>
