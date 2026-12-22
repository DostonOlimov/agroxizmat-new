@props(['url'])
@php($host = (string) parse_url($url, PHP_URL_HOST))
@if (Str::contains($host, ['instagram', 't.me', 'telegram', 'youtu', 'facebook']))
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes }}>
        @if (Str::contains($host, 'instagram'))
            <rect x="3" y="3" width="18" height="18" rx="5" />
            <circle cx="12" cy="12" r="4" />
            <path d="M17 7h.01" />
        @elseif (Str::contains($host, 'youtu'))
            <rect x="2" y="5" width="20" height="14" rx="4" />
            <path d="m10 9 5 3-5 3Z" />
        @elseif (Str::contains($host, 'facebook'))
            <path d="M17 3h-3a4 4 0 0 0-4 4v3H7v4h3v7h4v-7h3l1-4h-4V7.5a.5.5 0 0 1 .5-.5H17Z" />
        @else
            <path d="M21 4 2.5 11.2l6 2.3L18 7l-7.2 8.2 6.2 4.8Z" />
            <path d="M8.5 13.5V20l2.9-3.9" />
        @endif
    </svg>
@else
    <x-heroicon-o-globe-alt aria-hidden="true" {{ $attributes }} />
@endif
