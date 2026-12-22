<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Contracts\View\View;

/** /{til}/{slug}: filial, keyin sahifa, keyin yangilik. */
class ContentController extends Controller
{
    public function __invoke(string $slug): View
    {
        if ($branch = Branch::visible()->with('media')->firstWhere('slug', $slug)) {
            return view('site.branch', [
                'branch' => $branch,
                'employees' => $branch->employees()->visible()->with(['media', 'biography'])->get(),
                'branches' => Branch::visible()->get(),
            ]);
        }

        $entry = Page::published()->where('slug', $slug)->first()
            ?? Post::published()->with('media')->where('slug', $slug)->firstOrFail();

        return view('site.content', ['entry' => $entry]);
    }
}
