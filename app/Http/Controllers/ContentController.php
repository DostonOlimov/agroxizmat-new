<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Post;
use Illuminate\Contracts\View\View;

/** /{til}/{slug}: avval sahifa, topilmasa yangilik (eski saytdagi tartib). */
class ContentController extends Controller
{
    public function __invoke(string $slug): View
    {
        $entry = Page::published()->where('slug', $slug)->first()
            ?? Post::published()->with('media')->where('slug', $slug)->firstOrFail();

        return view('site.content', ['entry' => $entry]);
    }
}
