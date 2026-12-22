<?php

use App\Enums\MessageType;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PollController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\SitemapXmlController;
use App\Http\Controllers\StructureController;
use App\Http\Middleware\ContentSecurityPolicy;
use App\Http\Middleware\SetLocale;
use App\Rules\UniqueContentSlug;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect('/'.config('locales.default')));

// Tashqi saytlardagi eski fayl havolalari (/uploads/2024/08/hujjat.pdf).
Route::get('/uploads/{path}', fn (string $path) => redirect('/storage/uploads/'.implode('/', array_map(rawurlencode(...), explode('/', $path))), 301))
    ->where('path', '.+');

Route::get('/sitemap.xml', SitemapXmlController::class);
Route::get('/robots.txt', fn () => response(app()->isProduction()
    ? "User-agent: *\nDisallow: /admin\nDisallow: /*/search\n\nSitemap: ".url('sitemap.xml')."\n"
    : "User-agent: *\nDisallow: /\n")->header('Content-Type', 'text/plain'));

Route::prefix('{locale}')
    ->whereIn('locale', array_keys(config('locales.supported')))
    ->middleware([SetLocale::class, ContentSecurityPolicy::class])
    ->group(function () {
        Route::get('/', HomeController::class)->name('home');
        Route::get('/news', NewsController::class)->name('news');
        Route::get('/category/{category:slug}', CategoryController::class)->name('category');

        Route::get('/search', SearchController::class)->name('search')->middleware('throttle:60,1');
        Route::post('/poll', PollController::class)->name('poll')->middleware('throttle:10,60');
        Route::get('/kontakty', fn () => redirect()->route('contact', status: 301));

        // Slug'lar eski saytdagi bilan bir xil, shu jumladan "hududif" yozuvi ham.
        Route::get('/rukovodstvo', [StructureController::class, 'leadership'])->name('leadership');
        Route::get('/hududif-filliallar', [StructureController::class, 'branches'])->name('branches');
        Route::get('/centeroffice', [StructureController::class, 'departments'])->name('departments');
        Route::get('/map', SitemapController::class)->name('map');

        Route::get('/documents', DocumentController::class)->name('documents');
        Route::get('/service', ServiceController::class)->name('services');
        Route::get('/album', [GalleryController::class, 'albums'])->name('albums');
        Route::get('/album/{album}', [GalleryController::class, 'album'])->whereNumber('album')->name('album');
        Route::get('/video', [GalleryController::class, 'videos'])->name('videos');

        // Eski saytda takrorlangan yoki bo'sh turgan bo'limlar.
        foreach ([
            'nd' => 'documents', 'opendata' => 'documents', 'konstituciya' => 'konunlar',
            'davxarid' => 'xaridlar', 'pryamoy' => 'xaridlar', 'sapiente_delectus' => 'paxta_nd',
            'uslugi reestr' => 'davlat-xizmatlari',
            'aboutegov' => 'e-gov', 'about2' => 'maininfo', 'openreestr' => 'reestr_uslug',
        ] as $old => $new) {
            Route::get("/{$old}", fn () => redirect()->route('content', $new, 301));
        }

        foreach (MessageType::cases() as $type) {
            Route::get("/{$type->value}", [MessageController::class, 'create'])
                ->defaults('type', $type->value)->name($type->value);
            Route::post("/{$type->value}", [MessageController::class, 'store'])
                ->defaults('type', $type->value)->name("{$type->value}.store")->middleware('throttle:30,1');
        }

        // Eski saytdagi /site/{slug} manzillari.
        Route::get('/site/{slug}', fn (string $slug) => redirect()->route('content', ['slug' => $slug], 301))
            ->where('slug', UniqueContentSlug::PATTERN);

        // Eng oxirida turishi shart: qolgan barcha manzillarni qamraydi.
        Route::get('/{slug}', ContentController::class)
            ->where('slug', UniqueContentSlug::PATTERN)
            ->name('content');
    });
