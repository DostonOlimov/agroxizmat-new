<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetAdminLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        // Filament tarjimalari "uz" kodi ostida saqlanadi.
        app()->setLocale('uz');

        return $next($request);
    }
}
