<?php

namespace App\Http\Controllers;

use App\Models\DocumentSection;
use Illuminate\Contracts\View\View;

class DocumentController extends Controller
{
    public function __invoke(): View
    {
        return view('site.documents', [
            'groups' => DocumentSection::visible()
                ->withCount(['documents' => fn ($query) => $query->where('is_published', true)])
                ->get()
                ->groupBy(fn (DocumentSection $section): string => $section->group->value),
        ]);
    }
}
