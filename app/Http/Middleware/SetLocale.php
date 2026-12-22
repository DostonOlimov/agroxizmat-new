<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->route('locale') ?? config('locales.default');

        app()->setLocale($locale);
        URL::defaults(['locale' => $locale]);

        // Kontroller metodlariga til parametri uzatilmasin.
        $request->route()?->forgetParameter('locale');

        return $next($request);
    }
}
