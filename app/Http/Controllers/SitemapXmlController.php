<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Branch;
use App\Models\DocumentSection;
use App\Models\Page;
use App\Models\Post;
use App\Models\Service;
use Carbon\CarbonInterface;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

/** Qidiruv tizimlari uchun /sitemap.xml: har bir sahifa barcha tillardagi nusxasi bilan. */
class SitemapXmlController extends Controller
{
    private const SECTIONS = ['', 'news', 'service', 'documents', 'rukovodstvo', 'centeroffice', 'hududif-filliallar', 'album', 'video', 'contact', 'appeal', 'map'];

    public function __invoke(): Response
    {
        return response(Cache::remember('sitemap.xml', 3600, $this->build(...)))->header('Content-Type', 'application/xml');
    }

    private function build(): string
    {
        $sitemap = Sitemap::create();

        foreach (self::SECTIONS as $path) {
            $this->add($sitemap, $path);
        }

        foreach ([Service::visible(), Branch::visible(), DocumentSection::visible(), Page::published(), Post::published()] as $query) {
            $query->select(['id', 'slug', 'updated_at'])->get()->each(fn ($item) => $this->add($sitemap, rawurlencode($item->slug), $item->updated_at));
        }

        Album::visible()->whereHas('media')->get()->each(fn (Album $album) => $this->add($sitemap, "album/{$album->id}", $album->updated_at));

        return $sitemap->render();
    }

    private function add(Sitemap $sitemap, string $path, ?CarbonInterface $modified = null): void
    {
        $locales = config('locales.supported');

        foreach (array_keys($locales) as $locale) {
            $url = Url::create(url(rtrim("{$locale}/{$path}", '/')));
            $modified && $url->setLastModificationDate($modified);

            foreach ($locales as $code => $settings) {
                $url->addAlternate(url(rtrim("{$code}/{$path}", '/')), $settings['hreflang']);
            }

            $sitemap->add($url);
        }
    }
}
