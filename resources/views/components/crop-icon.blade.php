@props(['slug'])
@php
    $crop = match (true) {
        Str::contains($slug, ['pahta', 'paxta', 'hlop']) => 'cotton',
        Str::contains($slug, ['zern', 'don-']) => 'grain',
        Str::contains($slug, ['seman', 'urug']) => 'seed',
        $slug === 'uchenbiy' => 'course',
        default => 'document',
    };
@endphp
@if ($crop === 'course')
    <x-heroicon-o-academic-cap aria-hidden="true" {{ $attributes }} />
@elseif ($crop === 'document')
    <x-heroicon-o-document-text aria-hidden="true" {{ $attributes }} />
@else
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes }}>
        @if ($crop === 'cotton')
            <path d="M7.5 13a3.5 3.5 0 1 1 1.2-6.8 3.5 3.5 0 0 1 6.6 0A3.5 3.5 0 1 1 16.5 13" />
            <path d="M12 11.5c-1.6 1.5-3.5 1.9-5.7 1.5.9 2.5 3 3.7 5.7 3.7s4.8-1.2 5.7-3.7c-2.2.4-4.1 0-5.7-1.5Z" />
            <path d="M12 16.7c0 1.9-.6 3.3-2 4.3" />
        @elseif ($crop === 'grain')
            <path d="M2 22 16 8" />
            <path d="M3.47 12.53 5 11l1.53 1.53a3.5 3.5 0 0 1 0 4.94L5 19l-1.53-1.53a3.5 3.5 0 0 1 0-4.94Z" />
            <path d="M7.47 8.53 9 7l1.53 1.53a3.5 3.5 0 0 1 0 4.94L9 15l-1.53-1.53a3.5 3.5 0 0 1 0-4.94Z" />
            <path d="M11.47 4.53 13 3l1.53 1.53a3.5 3.5 0 0 1 0 4.94L13 11l-1.53-1.53a3.5 3.5 0 0 1 0-4.94Z" />
            <path d="M20 2h2v2a4 4 0 0 1-4 4h-2V6a4 4 0 0 1 4-4Z" />
            <path d="M11.47 17.47 13 19l-1.53 1.53a3.5 3.5 0 0 1-4.94 0L5 19l1.53-1.53a3.5 3.5 0 0 1 4.94 0Z" />
            <path d="M15.47 13.47 17 15l-1.53 1.53a3.5 3.5 0 0 1-4.94 0L9 15l1.53-1.53a3.5 3.5 0 0 1 4.94 0Z" />
            <path d="M19.47 9.47 21 11l-1.53 1.53a3.5 3.5 0 0 1-4.94 0L13 11l1.53-1.53a3.5 3.5 0 0 1 4.94 0Z" />
        @else
            <path d="M7 20h10" />
            <path d="M10 20c5.5-2.5.8-6.4 3-10" />
            <path d="M9.5 9.4c1.1.8 1.8 2.2 2.3 3.7-2 .4-3.5.4-4.8-.3-1.2-.6-2.3-1.9-3-4.2 2.8-.5 4.4 0 5.5.8Z" />
            <path d="M14.1 6a7 7 0 0 0-1.1 4c1.9-.1 3.3-.6 4.3-1.4 1-1 1.6-2.3 1.7-4.6-2.7.1-4 1-4.9 2Z" />
        @endif
    </svg>
@endif
