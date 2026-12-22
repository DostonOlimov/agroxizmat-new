@props(['title' => null, 'description' => null, 'image' => null, 'type' => 'website'])
@php
    use App\Enums\MenuLocation;
    use App\Models\MenuItem;

    $locales = config('locales.supported');
    $current = app()->getLocale();
    $path = Str::after(request()->path(), $current);
    $social = MenuItem::tree(MenuLocation::Social);
    $fullTitle = $title ? $title.' — '.__('site.name') : __('site.name');
    $description = Str::limit(Str::squish(html_entity_decode(strip_tags(str_replace('<', ' <', (string) $description)))), 160) ?: __('site.description');
    $page = (int) request()->query('page');
    $canonical = url()->current().($page > 1 ? "?page={$page}" : '');
@endphp
<!DOCTYPE html>
<html lang="{{ $locales[$current]['hreflang'] ?? 'uz' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ $canonical }}">
    <meta property="og:type" content="{{ $type }}">
    <meta property="og:title" content="{{ $title ?? __('site.name') }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:site_name" content="{{ __('site.name') }}">
    <meta property="og:image" content="{{ url($image ?: 'logo_new.png') }}">
    @foreach ($locales as $code => $locale)
        <link rel="alternate" hreflang="{{ $locale['hreflang'] }}" href="{{ url($code.$path) }}">
    @endforeach
    {{-- Sahifa chizilishidan oldin ishlashi kerak, aks holda matn hajmi ko'z oldida o'zgaradi. --}}
    <script nonce="{{ Vite::cspNonce() }}">
        try {
            document.documentElement.dataset.text = localStorage.getItem('text') || '0';
            document.documentElement.classList.toggle('contrast', localStorage.getItem('contrast') === '1');
        } catch (e) {}
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-stone-50 text-stone-900">
    <div class="bg-green-900 text-sm text-green-50">
        <div class="mx-auto flex max-w-6xl flex-wrap justify-between gap-x-6 gap-y-2 px-4 py-2">
            <nav class="flex flex-wrap gap-4">
                @foreach (MenuItem::tree(MenuLocation::Top) as $item)
                    <a class="hover:underline" href="{{ $item->href() }}">{{ $item->label }}</a>
                @endforeach
            </nav>
            <div class="flex flex-wrap items-center gap-x-6 gap-y-2">
            <div role="group" aria-label="{{ __('site.accessibility') }}" class="flex gap-1" data-accessibility hidden>
                <button type="button" class="px-2 hover:underline" data-text-step="-1" aria-label="{{ __('site.text_smaller') }}" title="{{ __('site.text_smaller') }}">A−</button>
                <button type="button" class="px-2 hover:underline" data-text-step="1" aria-label="{{ __('site.text_larger') }}" title="{{ __('site.text_larger') }}">A+</button>
                <button type="button" class="px-2 hover:underline" data-contrast aria-pressed="false" aria-label="{{ __('site.contrast') }}" title="{{ __('site.contrast') }}">◐</button>
            </div>
            <nav class="flex flex-wrap gap-4">
                @foreach ($locales as $code => $locale)
                    <a href="{{ url($code.$path) }}" hreflang="{{ $locale['hreflang'] }}" @class(['hover:underline', 'font-semibold underline' => $code === $current]) @if ($code === $current) aria-current="true" @endif>{{ $locale['name'] }}</a>
                @endforeach
            </nav>
            </div>
        </div>
    </div>
    <header class="border-b border-stone-200 bg-white">
        <div class="mx-auto max-w-6xl px-4 py-4">
            <div class="flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-4">
                <img src="{{ asset('logo_new.png') }}" alt="" width="64" height="64" class="rounded-full">
                <span class="max-w-md leading-snug">
                    <span class="block text-lg font-semibold">{{ __('site.name') }}</span>
                    <span class="block text-sm opacity-80">{{ __('site.status') }}</span>
                </span>
            </a>
            <form action="{{ route('search') }}" role="search" class="flex">
                <input type="search" name="q" required minlength="3" maxlength="100" aria-label="{{ __('site.search') }}" placeholder="{{ __('site.search') }}" class="w-44 rounded-l border border-stone-300 bg-white px-3 py-2">
                <button type="submit" class="rounded-r border border-l-0 border-stone-300 px-3 py-2 hover:bg-green-50">{{ __('site.search_button') }}</button>
            </form>
            <a href="{{ route('appeal') }}" class="rounded bg-green-800 px-4 py-2 font-medium text-white hover:bg-green-900">{{ __('site.send_appeal') }}</a>
            </div>
            <nav class="mt-4 flex flex-wrap gap-x-6 gap-y-2" aria-label="{{ __('site.menu') }}">
                @foreach (MenuItem::tree(MenuLocation::Main) as $item)
                    @if ($item->children->isEmpty())
                        <a class="hover:text-green-800 hover:underline" href="{{ $item->href() }}">{{ $item->label }}</a>
                    @else
                        <details class="relative" name="main-menu">
                            <summary class="cursor-pointer hover:text-green-800">{{ $item->label }}</summary>
                            <div class="absolute left-0 z-10 mt-2 w-72 max-w-[80vw] rounded border border-stone-200 bg-white py-2 shadow-lg">
                                @foreach ($item->children as $child)
                                    <a class="block px-4 py-2 hover:bg-green-50" href="{{ $child->href() }}">{{ $child->label }}</a>
                                @endforeach
                            </div>
                        </details>
                    @endif
                @endforeach
            </nav>
        </div>
    </header>
    <main class="mx-auto w-full max-w-6xl grow px-4 py-8">{{ $slot }}</main>
    <footer class="bg-green-950 text-sm text-green-100">
        <div class="mx-auto flex max-w-6xl flex-wrap justify-between gap-4 px-4 py-6">
            <p>{{ date('Y') }} | {{ __('site.name') }}</p>
            <nav class="flex gap-4">
                @foreach ($social as $item)
                    <a class="hover:underline" href="{{ $item->href() }}" rel="noopener">{{ $item->label }}</a>
                @endforeach
            </nav>
        </div>
    </footer>
</body>
</html>
