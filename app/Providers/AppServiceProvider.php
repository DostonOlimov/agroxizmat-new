<?php

namespace App\Providers;

use App\Support\TranslationLoader;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Translation\FileLoader;
use Spatie\Translatable\Facades\Translatable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->extend('translation.loader', fn (FileLoader $loader, Application $app): TranslationLoader => new TranslationLoader($app['files'], $loader->paths()));
    }

    public function boot(): void
    {
        Model::shouldBeStrict(! $this->app->isProduction());

        URL::forceHttps($this->app->isProduction());
        TrustProxies::at(config('site.trusted_proxies'));

        // Tarjima bo'lmasa avval asosiy til, u ham bo'lmasa mavjud istalgan til ko'rsatiladi.
        Translatable::fallback(fallbackLocale: config('locales.default'), fallbackAny: true);
    }
}
