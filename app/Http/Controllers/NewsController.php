<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Contracts\View\View;

class NewsController extends Controller
{
    public function __invoke(): View
    {
        return view('site.posts', [
            'title' => __('site.news'),
            'description' => null,
            'posts' => Post::published()->with('media')->latest('published_at')->paginate(12),
        ]);
    }
}
