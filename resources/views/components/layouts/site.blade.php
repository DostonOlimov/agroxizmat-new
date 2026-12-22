@props(['title' => null, 'description' => null, 'image' => null, 'type' => 'website', 'wide' => false])
@php
    use App\Enums\MenuLocation;
    use App\Models\MenuItem;

    $locales = config('locales.supported');
    $current = app()->getLocale();
    $path = Str::after(request()->path(), $current);
    $social = MenuItem::tree(MenuLocation::Social);
    $mainMenu = MenuItem::tree(MenuLocation::Main);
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
    <link rel="icon" type="image/webp" href="{{ asset('logo_new-192.webp') }}">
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
        document.documentElement.classList.add('js');
        try {
            document.documentElement.dataset.text = localStorage.getItem('text') || '0';
            document.documentElement.classList.toggle('contrast', localStorage.getItem('contrast') === '1');
        } catch (e) {}
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-white text-stone-900">
    <div class="bg-green-900 text-sm text-green-100 dark:border-b dark:border-stone-200 dark:bg-green-950">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-x-6 px-4 py-1.5 zoomed:flex-wrap">
            <nav class="flex flex-wrap gap-x-6 gap-y-1">
                @foreach (MenuItem::tree(MenuLocation::Top) as $item)
                    @php($isPhone = str_starts_with($item->url, 'tel:'))
                    <a @class(['inline-flex items-center gap-1.5 py-1 hover:text-gold-400', 'xl:hidden zoomed:inline-flex' => $isPhone, 'max-md:hidden' => ! $isPhone]) href="{{ $item->href() }}">
                        @if ($isPhone)
                            <x-heroicon-o-phone class="size-5 shrink-0 text-gold-400 sm:size-4" aria-hidden="true" />
                        @endif
                        <span @class(['max-sm:sr-only' => $isPhone])>{{ $item->label }}</span>
                    </a>
                @endforeach
            </nav>
            <div class="flex shrink-0 items-center gap-x-2 sm:gap-x-3 zoomed:shrink zoomed:flex-wrap">
                <div role="group" aria-label="{{ __('site.accessibility') }}" class="flex" data-accessibility hidden>
                    <button type="button" class="min-w-8 cursor-pointer rounded-md px-2 py-1 hover:bg-green-950 hover:text-gold-400" data-text-step="-1" aria-label="{{ __('site.text_smaller') }}" title="{{ __('site.text_smaller') }}">A−</button>
                    <button type="button" class="min-w-8 cursor-pointer rounded-md px-2 py-1 hover:bg-green-950 hover:text-gold-400" data-text-step="1" aria-label="{{ __('site.text_larger') }}" title="{{ __('site.text_larger') }}">A+</button>
                    <button type="button" class="min-w-8 cursor-pointer rounded-md px-2 py-1 hover:bg-green-950 hover:text-gold-400" data-contrast aria-pressed="false" aria-label="{{ __('site.contrast') }}" title="{{ __('site.contrast') }}">◐</button>
                </div>
                <span class="h-4 w-px bg-[#fff4]" aria-hidden="true"></span>
                <details class="group relative" data-menu>
                    <summary class="flex cursor-pointer items-center gap-1.5 rounded-md px-2 py-1 font-medium select-none hover:bg-green-950 hover:text-gold-400">
                        <x-heroicon-o-globe-alt class="size-4 text-gold-400" aria-hidden="true" />
                        {{ $locales[$current]['name'] }}
                        <x-heroicon-o-chevron-down class="size-3.5 transition-transform group-open:rotate-180" aria-hidden="true" />
                    </summary>
                    <nav class="absolute right-0 z-40 mt-2 w-44 rounded-xl border border-stone-200 bg-white p-1.5 text-base text-stone-900 shadow-xl">
                        @foreach ($locales as $code => $locale)
                            <a href="{{ url($code.$path) }}" hreflang="{{ $locale['hreflang'] }}" lang="{{ $locale['hreflang'] }}" @class(['flex items-center justify-between rounded-lg px-3 py-2 hover:bg-green-50 hover:text-green-800', 'font-semibold text-green-800' => $code === $current]) @if ($code === $current) aria-current="true" @endif>
                                {{ $locale['name'] }}
                                @if ($code === $current)
                                    <x-heroicon-o-check class="size-4" aria-hidden="true" />
                                @endif
                            </a>
                        @endforeach
                    </nav>
                </details>
            </div>
        </div>
    </div>
    {{-- contents: menyu sarlavha bilan cheklanmay, butun sahifa bo'ylab yopishib turishi uchun. --}}
    <header class="contents">
        <div class="mx-auto flex w-full max-w-7xl flex-wrap items-center gap-x-8 gap-y-4 px-4 py-4 lg:flex-nowrap lg:py-5 zoomed:flex-wrap">
            <a href="{{ route('home') }}" class="flex min-w-0 flex-1 items-center gap-3 sm:gap-4 lg:flex-none">
                <img src="{{ asset('logo_new-192.webp') }}" alt="" width="80" height="80" class="size-14 shrink-0 rounded-full sm:size-20">
                <span class="min-w-0 lg:max-w-88">
                    <span class="block leading-snug font-semibold text-balance text-green-950 sm:text-lg dark:text-stone-900">{{ __('site.name') }}</span>
                    <span class="mt-1 block text-sm leading-snug text-stone-600 max-sm:hidden">{{ __('site.status') }}</span>
                </span>
            </a>
            <button type="button" data-nav-toggle aria-expanded="false" aria-controls="main-nav" aria-label="{{ __('site.menu') }}" class="group hidden size-11 shrink-0 cursor-pointer items-center justify-center rounded-lg bg-green-950 text-gold-400 max-lg:js:inline-flex">
                <x-heroicon-o-bars-3 class="size-6 group-aria-expanded:hidden" aria-hidden="true" />
                <x-heroicon-o-x-mark class="hidden size-6 group-aria-expanded:block" aria-hidden="true" />
            </button>
            <form action="{{ route('search') }}" role="search" class="relative max-lg:order-last max-lg:w-full lg:min-w-0 lg:flex-1 zoomed:lg:min-w-60">
                <input type="search" name="q" required minlength="3" maxlength="100" aria-label="{{ __('site.search') }}" placeholder="{{ __('site.search') }}" class="h-12 w-full rounded-lg border border-stone-200 bg-stone-100 pr-14 pl-4 transition-colors placeholder:text-stone-600 hover:border-green-700 focus:border-green-700 focus:bg-white">
                <button type="submit" aria-label="{{ __('site.search_button') }}" title="{{ __('site.search_button') }}" class="absolute inset-y-1 right-1 grid w-11 cursor-pointer place-items-center rounded-md bg-green-950 text-gold-400 transition-colors hover:bg-gold-400 hover:text-green-950"><x-heroicon-o-magnifying-glass class="size-5" aria-hidden="true" /></button>
            </form>
            <div class="flex shrink-0 items-center gap-3 border-l border-stone-200 pl-8 max-xl:hidden zoomed:hidden">
                <span class="grid size-11 place-items-center rounded-lg bg-green-950 text-gold-400"><x-heroicon-o-phone class="size-5" aria-hidden="true" /></span>
                <span>
                    <a class="block font-semibold whitespace-nowrap hover:text-green-800" href="tel:{{ preg_replace('/[^+\d]/', '', config('site.phone')) }}">{{ config('site.phone') }}</a>
                    <span class="block text-sm text-stone-600">{{ Str::before(__('site.work_hours'), ',') }}</span>
                </span>
            </div>
            <a href="{{ route('appeal') }}" class="button button-gold h-12 shrink-0 max-sm:hidden"><x-heroicon-o-pencil-square class="size-5" aria-hidden="true" />{{ __('site.send_appeal') }}</a>
        </div>
        <nav id="main-nav" data-nav aria-label="{{ __('site.menu') }}" class="z-30 border-stone-200 bg-white max-lg:border-y max-lg:js:not-data-open:hidden lg:sticky lg:top-0 lg:bg-green-900 lg:text-green-100 lg:shadow-md dark:border-y dark:lg:bg-green-950">
            <div class="mx-auto flex max-w-7xl flex-col gap-1 px-4 py-2 lg:flex-row lg:flex-wrap lg:justify-between lg:px-1.5 xl:px-4 zoomed:justify-start">
                <a href="{{ route('home') }}" aria-label="{{ __('site.home') }}" title="{{ __('site.home') }}" @class(['grid place-items-center rounded-lg px-3 transition-colors max-xl:hidden zoomed:hidden', 'bg-gold-400 text-green-950' => request()->routeIs('home'), 'hover:bg-green-950 hover:text-gold-400' => ! request()->routeIs('home')])><x-heroicon-o-home class="size-5" aria-hidden="true" /></a>
                @foreach ($mainMenu as $item)
                    @php($isActive = $item->href() === url()->current() || $item->children->contains(fn ($child) => $child->href() === url()->current()))
                    @php($itemClass = 'rounded-lg px-2.5 py-2.5 font-medium transition-colors lg:text-[0.9375rem] xl:px-3.5 xl:text-base '.($isActive ? 'bg-gold-400 text-green-950' : 'hover:bg-green-50 hover:text-green-800 lg:hover:bg-green-950 lg:hover:text-gold-400'))
                    @if ($item->children->isEmpty())
                        <a class="{{ $itemClass }}" @if ($isActive) aria-current="page" @endif href="{{ $item->href() }}">{{ $item->label }}</a>
                    @else
                        <details class="group relative" name="main-menu" data-menu>
                            <summary class="flex cursor-pointer items-center gap-1.5 select-none max-lg:justify-between {{ $itemClass }} {{ $isActive ? '' : 'group-open:bg-green-50 group-open:text-green-800 lg:group-open:bg-green-950 lg:group-open:text-gold-400' }}">
                                {{ $item->label }}
                                <x-heroicon-o-chevron-down class="size-4 transition-transform group-open:rotate-180" aria-hidden="true" />
                            </summary>
                            <div class="bg-white text-stone-900 max-lg:my-1 max-lg:ml-3 max-lg:border-l-2 max-lg:border-green-200 max-lg:pl-2 lg:absolute lg:left-0 lg:mt-2 lg:group-data-flip:right-0 lg:group-data-flip:left-auto lg:max-h-[70vh] lg:w-88 lg:overflow-y-auto lg:rounded-b-xl lg:border lg:border-t-4 lg:border-stone-200 lg:border-t-gold-500 lg:p-2 lg:shadow-xl">
                                @foreach ($item->children as $child)
                                    <a @class(['block rounded-lg px-3 py-2 leading-snug hover:bg-green-50 hover:text-green-800', 'bg-green-50 font-semibold text-green-800' => $child->href() === url()->current()]) href="{{ $child->href() }}">{{ $child->label }}</a>
                                @endforeach
                            </div>
                        </details>
                    @endif
                @endforeach
                <a href="{{ route('appeal') }}" class="button my-2 sm:hidden">{{ __('site.send_appeal') }}</a>
            </div>
        </nav>
    </header>
    <main class="grow">
        {{ $header ?? '' }}
        @if ($wide)
            {{ $slot }}
        @else
            <div class="mx-auto w-full max-w-7xl px-4 py-10 sm:py-12">{{ $slot }}</div>
        @endif
    </main>
    <footer class="border-t-4 border-gold-500 bg-green-950 text-green-100">
        <div class="border-b border-[#fff3]">
            <dl class="mx-auto grid max-w-7xl gap-x-8 gap-y-6 px-4 py-8 sm:grid-cols-2 lg:grid-cols-4 lg:py-10">
                <div class="flex items-start gap-4">
                    <span class="grid size-11 shrink-0 place-items-center rounded-lg bg-[#fff2] text-gold-400"><x-heroicon-o-map-pin class="size-5" aria-hidden="true" /></span>
                    <div class="min-w-0">
                        <dt class="text-sm text-green-200">{{ __('site.address_label') }}</dt>
                        <dd class="mt-1 leading-snug font-medium">{{ __('site.address') }}<span class="mt-1 block text-sm font-normal text-green-200">{{ __('site.landmark') }}</span></dd>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <span class="grid size-11 shrink-0 place-items-center rounded-lg bg-[#fff2] text-gold-400"><x-heroicon-o-clock class="size-5" aria-hidden="true" /></span>
                    <div class="min-w-0">
                        <dt class="text-sm text-green-200">{{ __('site.hours') }}</dt>
                        <dd class="mt-1 leading-snug font-medium">{{ Str::before(__('site.work_hours'), ', ') }}<span class="mt-1 block text-sm font-normal text-green-200">{{ Str::ucfirst(Str::after(__('site.work_hours'), ', ')) }}</span></dd>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <span class="grid size-11 shrink-0 place-items-center rounded-lg bg-[#fff2] text-gold-400"><x-heroicon-o-phone class="size-5" aria-hidden="true" /></span>
                    <div class="min-w-0">
                        <dt class="text-sm text-green-200">{{ __('site.phone') }}</dt>
                        <dd class="mt-1 leading-snug font-medium"><a class="hover:text-gold-400" href="tel:{{ preg_replace('/[^+\d]/', '', config('site.phone')) }}">{{ config('site.phone') }}</a></dd>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <span class="grid size-11 shrink-0 place-items-center rounded-lg bg-[#fff2] text-gold-400"><x-heroicon-o-envelope class="size-5" aria-hidden="true" /></span>
                    <div class="min-w-0">
                        <dt class="text-sm text-green-200">{{ __('site.email') }}</dt>
                        <dd class="mt-1 leading-snug font-medium"><a class="[overflow-wrap:anywhere] hover:text-gold-400" href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a></dd>
                    </div>
                </div>
            </dl>
        </div>
        <div class="mx-auto grid max-w-7xl gap-x-8 gap-y-10 px-4 py-12 sm:grid-cols-2 lg:grid-cols-[1.35fr_repeat(4,1fr)]">
            <div class="sm:max-lg:col-span-2">
                <a href="{{ route('home') }}" class="inline-block">
                    <img src="{{ asset('logo_new-192.webp') }}" alt="" width="80" height="80" loading="lazy" class="size-20 rounded-full bg-[#fff]">
                    <span class="mt-4 block max-w-sm leading-snug font-semibold text-balance">{{ __('site.name') }}</span>
                </a>
                <p class="mt-2 max-w-sm text-sm text-green-200">{{ __('site.status') }}</p>
                @if ($social->isNotEmpty())
                    <ul class="mt-5 flex flex-wrap gap-2">
                        @foreach ($social as $item)
                            <li>
                                <a href="{{ $item->href() }}" rel="noopener" aria-label="{{ $item->label }}" title="{{ $item->label }}" class="grid size-11 place-items-center rounded-lg bg-[#fff2] transition-colors hover:bg-gold-400 hover:text-green-950"><x-social-icon :url="$item->url" class="size-5" /></a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
            @foreach ($mainMenu->filter(fn ($item) => $item->children->isNotEmpty()) as $item)
                {{-- Telefonda bu bo'limlar yuqoridagi menyuda bor, sahifani uzaytirmaydi. --}}
                <nav aria-labelledby="footer-menu-{{ $item->id }}" class="max-sm:hidden">
                    <h2 id="footer-menu-{{ $item->id }}" class="font-semibold text-gold-400">{{ $item->label }}</h2>
                    <ul class="mt-4 space-y-2.5 text-[0.9375rem] leading-snug">
                        @foreach ($item->children->take(5) as $child)
                            <li><a class="inline-block hover:text-gold-400" href="{{ $child->href() }}">{{ $child->label }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            @endforeach
        </div>
        <div class="border-t border-[#fff3] text-sm">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-x-8 gap-y-3 px-4 py-4">
                <p class="text-green-200">© {{ date('Y') }} {{ __('site.name') }}</p>
                <div class="flex flex-wrap items-center gap-x-6 gap-y-2">
                    @foreach ($mainMenu->filter(fn ($item) => $item->children->isEmpty()) as $item)
                        <a class="hover:text-gold-400" href="{{ $item->href() }}">{{ $item->label }}</a>
                    @endforeach
                    <a class="hover:text-gold-400" href="{{ route('map') }}">{{ __('site.map') }}</a>
                    <a class="inline-flex items-center gap-2 rounded-lg bg-[#fff2] px-3 py-2 font-medium hover:bg-gold-400 hover:text-green-950" href="#">{{ __('site.to_top') }}<x-heroicon-o-arrow-up class="size-4" aria-hidden="true" /></a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
