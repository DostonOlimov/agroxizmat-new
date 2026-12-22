<?php

namespace App\Http\Controllers;

use App\Enums\MenuLocation;
use App\Models\Branch;
use App\Models\DocumentSection;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\PollVote;
use App\Models\Post;
use App\Models\Service;
use App\Models\Slide;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /** Banner ostidagi tezkor havolalar, ko'rinish tartibida. */
    private const QUICK_PAGES = ['portal', 'blanka', 'onlayndogovora', 'sertificates'];

    public function __invoke(Request $request): View
    {
        return view('site.home', [
            'slides' => Slide::visible()->whereHas('media')->with('media')->get(),
            'quickPages' => Page::published()->whereIn('slug', self::QUICK_PAGES)->get()->toBase()
                ->concat(DocumentSection::visible()->whereIn('slug', self::QUICK_PAGES)->get())
                ->sortBy(fn (Page|DocumentSection $page): int => (int) array_search($page->slug, self::QUICK_PAGES, true)),
            'posts' => Post::published()->with('media')->latest('published_at')->limit(6)->get(),
            'services' => Service::visible()->get()->toBase()->concat(Page::published()->where('slug', 'uchenbiy')->get()),
            'branches' => Branch::visible()->get(),
            'links' => MenuItem::tree(MenuLocation::Links),
            'pollResults' => $request->hasCookie(PollController::COOKIE) ? PollVote::results() : null,
        ]);
    }
}
