<?php

namespace App\Http\Controllers;

use App\Enums\MenuLocation;
use App\Models\Album;
use App\Models\Branch;
use App\Models\DocumentSection;
use App\Models\MenuItem;
use Illuminate\Contracts\View\View;

/** Odamlar uchun sayt xaritasi: menyu va undan tashqarida qolgan bo'limlar. */
class SitemapController extends Controller
{
    public function __invoke(): View
    {
        return view('site.map', [
            'menu' => MenuItem::tree(MenuLocation::Main),
            'groups' => [
                'documents' => DocumentSection::visible()->get()->mapWithKeys(fn (DocumentSection $section): array => [route('content', $section->slug) => $section->title]),
                'branches' => Branch::visible()->get()->mapWithKeys(fn (Branch $branch): array => [route('content', $branch->slug) => $branch->name]),
                'albums' => Album::visible()->whereHas('media')->get()->mapWithKeys(fn (Album $album): array => [route('album', $album->id) => $album->title]),
            ],
        ]);
    }
}
