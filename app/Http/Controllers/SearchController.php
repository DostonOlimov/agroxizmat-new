<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Document;
use App\Models\DocumentSection;
use App\Models\Page;
use App\Models\Post;
use App\Models\Service;
use App\Support\UzbekLatin;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class SearchController extends Controller
{
    public const MIN_LENGTH = 3;

    private const LIMIT = 20;

    public function __invoke(Request $request): View
    {
        $input = $request->query('q');
        $query = Str::limit(Str::squish(is_string($input) ? $input : ''), 100, '');
        $tooShort = mb_strlen($query) < self::MIN_LENGTH;

        return view('site.search', [
            'query' => $query,
            'tooShort' => $tooShort,
            'pages' => $tooShort ? collect() : $this->pages($query),
            'documents' => $tooShort ? collect() : $this->matching(Document::published(), ['title', 'description'], $query)
                ->whereHas('section', fn (Builder $section) => $section->where('is_visible', true))
                ->with(['media', 'section'])->limit(self::LIMIT)->get(),
            'posts' => $tooShort ? null : $this->matching(Post::published(), ['title', 'content'], $query)
                ->with('media')->latest('published_at')->paginate(12)->withQueryString(),
        ]);
    }

    /** @return Collection<int, array{title: string, url: string}> */
    private function pages(string $query): Collection
    {
        return collect([
            [Service::visible(), ['title', 'summary', 'content'], 'title'],
            [Page::published(), ['title', 'content'], 'title'],
            [DocumentSection::visible(), ['title', 'description'], 'title'],
            [Branch::visible(), ['name'], 'name'],
        ])->flatMap(fn (array $source): Collection => $this->matching($source[0], $source[1], $query)
            ->limit(self::LIMIT)->get()->toBase()
            ->map(fn ($item): array => ['title' => $item->{$source[2]}, 'url' => route('content', $item->slug)]));
    }

    /**
     * Barcha tillardagi matndan qidiradi. JSON ustun matnga o'girilmasa,
     * MySQL katta-kichik harfni farqlaydi. Eski alifboda yozilgan so'rov yangi alifbodagi matnni ham topadi.
     *
     * @param  list<string>  $columns
     */
    private function matching(Builder $builder, array $columns, string $query): Builder
    {
        $patterns = array_map(
            fn (string $text): string => '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $text).'%',
            array_unique([$query, UzbekLatin::modernize($query)]),
        );

        return $builder->where(function (Builder $where) use ($columns, $patterns): void {
            foreach ($columns as $column) {
                foreach ($patterns as $pattern) {
                    $where->orWhereRaw("cast({$column} as char) like ? escape '!'", [$pattern]);
                }
            }
        });
    }
}
