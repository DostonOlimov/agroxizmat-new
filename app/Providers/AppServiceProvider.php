<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;
use Spatie\Translatable\Facades\Translatable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Model::shouldBeStrict(! $this->app->isProduction());

        // Tarjima bo'lmasa avval asosiy til, u ham bo'lmasa mavjud istalgan til ko'rsatiladi.
        Translatable::fallback(fallbackLocale: config('locales.default'), fallbackAny: true);
    }
}
