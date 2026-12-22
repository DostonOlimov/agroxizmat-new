<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Video;
use Illuminate\Contracts\View\View;

class GalleryController extends Controller
{
    public function albums(): View
    {
        return view('site.albums', ['albums' => Album::visible()->whereHas('media')->with('media')->get()]);
    }

    public function album(string $album): View
    {
        return view('site.album', ['album' => Album::visible()->with('media')->findOrFail($album)]);
    }

    public function videos(): View
    {
        return view('site.videos', ['videos' => Video::visible()->with('media')->get()]);
    }
}
