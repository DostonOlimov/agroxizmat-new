<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Contracts\View\View;

class CategoryController extends Controller
{
    public function __invoke(Category $category): View
    {
        abort_unless($category->is_visible, 404);

        return view('site.posts', [
            'title' => $category->name,
            'description' => $category->description,
            'posts' => $category->posts()->published()->with('media')->latest('published_at')->paginate(12),
        ]);
    }
}
