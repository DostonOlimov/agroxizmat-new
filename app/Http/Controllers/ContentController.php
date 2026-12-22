<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Document;
use App\Models\DocumentSection;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Contracts\View\View;

/** /{til}/{slug}: filial, hujjatlar bo'limi, keyin sahifa, keyin yangilik. */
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

        if ($section = DocumentSection::visible()->firstWhere('slug', $slug)) {
            [$closed, $open] = $section->documents()->published()->with('media')->get()
                ->partition(fn (Document $document): bool => $document->isClosed());

            return view('site.document-section', compact('section', 'open', 'closed'));
        }

        $entry = Page::published()->where('slug', $slug)->first()
            ?? Post::published()->with('media')->where('slug', $slug)->firstOrFail();

        return view('site.content', ['entry' => $entry]);
    }
}
