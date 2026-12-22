<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Post;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('site.home', [
            'posts' => Post::published()->with('media')->latest('published_at')->limit(6)->get(),
            'branches' => Branch::visible()->get(),
        ]);
    }
}
