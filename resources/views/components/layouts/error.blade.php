@props(['code'])
@php
    // Xato sahifasi bazaga murojaat qilmaydi: baza ishlamay qolganda ham ochilishi kerak.
    $locale = request()->segment(1);
    $locale = array_key_exists((string) $locale, config('locales.supported')) ? $locale : config('locales.default');
    $text = __("site.errors.{$code}", locale: $locale);
@endphp
<!DOCTYPE html>
<html lang="{{ config("locales.supported.{$locale}.hreflang") }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $text }}</title>
    @vite('resources/css/app.css')
</head>
<body class="grid min-h-screen place-items-center bg-stone-50 px-4 text-center text-stone-900">
    <main>
        <img src="{{ asset('logo_new.png') }}" alt="" width="96" height="96" class="mx-auto rounded-full">
        <p class="mt-6 text-stone-500">{{ $code }}</p>
        <h1 class="mt-1 text-2xl font-semibold">{{ $text }}</h1>
        <p class="mt-6"><a class="text-green-800 underline" href="{{ url($locale) }}">{{ __('site.home', locale: $locale) }}</a></p>
    </main>
</body>
</html>
