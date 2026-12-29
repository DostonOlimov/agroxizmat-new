<?php

use App\Support\UzbekLatin;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * O'zbekcha lotin matnlar yangi alifboga o'tkaziladi, kirillcha (uz-UZ) tarjima ichida lotincha qolganlari ham.
 * Orqaga qaytarilmaydi: avval bazadan nusxa oling.
 */
return new class extends Migration
{
    private const COLUMNS = [
        'albums' => ['title'],
        'branches' => ['name', 'address', 'working_hours'],
        'categories' => ['name', 'description'],
        'document_sections' => ['title', 'description'],
        'documents' => ['title', 'description'],
        'employees' => ['name', 'position', 'reception'],
        'menu_items' => ['label'],
        'pages' => ['title', 'content'],
        'posts' => ['title', 'content'],
        'service_prices' => ['heading', 'name', 'unit'],
        'services' => ['title', 'summary', 'content', 'price_note'],
        'slides' => ['title'],
        'videos' => ['title'],
    ];

    private const LOCALES = ['oz-OZ', 'uz-UZ'];

    public function up(): void
    {
        DB::transaction(function (): void {
            foreach (self::COLUMNS as $table => $columns) {
                foreach (DB::table($table)->get(['id', ...$columns]) as $row) {
                    $changed = array_filter(array_map($this->convert(...), array_intersect_key((array) $row, array_flip($columns))));

                    if ($changed !== []) {
                        DB::table($table)->where('id', $row->id)->update($changed);
                    }
                }
            }
        });
    }

    /** O'zgarish bo'lmasa null qaytaradi. */
    private function convert(?string $json): ?string
    {
        $old = json_decode((string) $json, true);

        if (! is_array($old)) {
            return null;
        }

        $new = $old;

        foreach (array_intersect(self::LOCALES, array_keys($old)) as $locale) {
            $new[$locale] = is_string($old[$locale]) ? UzbekLatin::modernize($old[$locale]) : $old[$locale];
        }

        return $new === $old ? null : json_encode($new, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    }
};
