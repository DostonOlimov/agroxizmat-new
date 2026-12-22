<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\DocumentSection;
use App\Models\Page;
use App\Models\Post;
use App\Models\Service;
use Illuminate\Contracts\View\View;

/** /{til}/{slug}: filial, xizmat, hujjatlar bo'limi, keyin sahifa, keyin yangilik. */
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

        if ($service = Service::visible()->with(['prices', 'documentSection', 'normsSection'])->firstWhere('slug', $slug)) {
            return view('site.service', [
                'service' => $service,
                'documents' => $service->documentSection?->is_visible ? $service->documentSection->publishedDocuments()[0] : collect(),
            ]);
        }

        if ($section = DocumentSection::visible()->firstWhere('slug', $slug)) {
            [$open, $closed] = $section->publishedDocuments();

            return view('site.document-section', compact('section', 'open', 'closed'));
        }

        $entry = Page::published()->where('slug', $slug)->first()
            ?? Post::published()->with('media')->where('slug', $slug)->firstOrFail();

        return view('site.content', [
            'entry' => $entry,
            'latest' => $entry instanceof Post
                ? Post::published()->whereKeyNot($entry->getKey())->latest('published_at')->limit(5)->get()
                : collect(),
        ]);
    }
}
