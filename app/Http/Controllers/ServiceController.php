<?php

namespace App\Http\Controllers;

use App\Models\DocumentSection;
use App\Models\Page;
use App\Models\Service;
use Illuminate\Contracts\View\View;

class ServiceController extends Controller
{
    /** Xizmatlar ro'yxati ostida ko'rsatiladigan yordamchi sahifalar, shu tartibda. */
    public const PAGES = ['davlat-xizmatlari', 'portal', 'onlayndogovora', 'sertinfo', 'sertificates', 'uchenbiy'];

    public function __invoke(): View
    {
        return view('site.services', [
            'services' => Service::visible()->get(),
            'links' => Page::published()->whereIn('slug', self::PAGES)->get()
                ->sortBy(fn (Page $page): int => (int) array_search($page->slug, self::PAGES, true))
                ->concat(DocumentSection::visible()->where('slug', 'blanka')->get()),
        ]);
    }
}
