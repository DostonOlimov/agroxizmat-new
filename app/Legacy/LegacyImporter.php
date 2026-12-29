<?php

namespace App\Legacy;

use App\Enums\MenuLocation;
use App\Models\Branch;
use App\Models\Category;
use App\Models\DocumentSection;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Post;
use App\Models\Service;
use App\Rules\UniqueContentSlug;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Yee CMS kontentini ko'chiradi. Yozuvlar legacy_id orqali topiladi, shuning uchun
 * takror ishga tushirish dublikat yaratmaydi. Yangi panelda keyinroq tahrirlangan
 * yozuvlar $force bo'lmasa ustidan yozilmaydi.
 */
class LegacyImporter
{
    private const MENUS = [
        'main-menu' => MenuLocation::Main,
        'top-menu' => MenuLocation::Top,
        'social' => MenuLocation::Social,
    ];

    private readonly ConnectionInterface $legacy;

    public function __construct(
        private readonly LegacyFiles $files,
        private readonly LegacyText $text,
        private readonly ImportReport $report,
        private readonly bool $dryRun = false,
        private readonly bool $force = false,
    ) {
        $this->legacy = DB::connection('legacy');
    }

    public function run(): void
    {
        $this->importCategories();
        // Eski sayt bir xil slug'da avval sahifani ko'rsatgan, shuning uchun sahifalar oldin.
        $this->importPages();
        $this->importPosts();
        $this->importMenu();
        $this->importMediaLibrary();
    }

    private function importCategories(): void
    {
        $translations = $this->langRows('post_category_lang', 'post_category_id');

        // depth 0 - Yee CMS'ning xizmatchi "root" yozuvi.
        foreach ($this->legacy->table('post_category')->where('depth', '>', 0)->orderBy('left_border')->get() as $sort => $row) {
            $label = "Kategoriya {$row->slug}";
            $names = $this->text->translations($translations->get($row->id, []), 'title', label: $label);

            // Seeder yaratgan "news" va "document" kategoriyalari qayta ishlatiladi.
            $category = Category::firstWhere('legacy_id', $row->id)
                ?? Category::whereNull('legacy_id')->firstWhere('slug', $row->slug)
                ?? new Category;

            $this->save('Kategoriyalar', $category, $row, [
                'slug' => $row->slug,
                'name' => $names ?: [config('locales.default') => $row->slug],
                'description' => $this->text->translations($translations->get($row->id, []), 'description', label: $label),
                'is_visible' => (bool) $row->visible,
                'sort' => $sort,
            ], adopt: $category->exists && $category->legacy_id === null);
        }
    }

    private function importPages(): void
    {
        $translations = $this->langRows('page_lang', 'page_id');

        foreach ($this->legacy->table('page')->orderBy('id')->get() as $row) {
            $this->importContent('Sahifalar', Page::class, $row, $translations->get($row->id, []));
        }
    }

    private function importPosts(): void
    {
        $translations = $this->langRows('post_lang', 'post_id');
        $categories = Category::whereNotNull('legacy_id')->pluck('id', 'legacy_id');

        foreach ($this->legacy->table('post')->orderBy('id')->get() as $row) {
            $post = $this->importContent('Yangiliklar', Post::class, $row, $translations->get($row->id, []), [
                'category_id' => $categories->get($row->category_id),
            ]);

            if ($post instanceof Post && filled($row->thumbnail)) {
                $this->importCover($post, $row->thumbnail);
            }
        }
    }

    /**
     * @param  class-string<Page|Post>  $class
     * @param  iterable<object>  $translations
     * @param  array<string, mixed>  $extra
     */
    private function importContent(string $section, string $class, object $row, iterable $translations, array $extra = []): ?Model
    {
        $label = "{$section} #{$row->id} ({$row->slug})";
        $slug = trim($row->slug);

        if (in_array(mb_strtolower($slug), UniqueContentSlug::RESERVED, true) || Branch::where('slug', $slug)->exists() || DocumentSection::where('slug', $slug)->exists() || Service::where('slug', $slug)->exists()) {
            $this->report->count($section, "o'tkazib yuborilgan");
            $this->report->warn("{$label}: bu manzilda tizim, filial, xizmat yoki hujjatlar sahifasi bor, ko'chirilmadi");

            return null;
        }

        $model = $class::firstWhere('legacy_id', $row->id) ?? new $class;
        $titles = $this->text->translations($translations, 'title', label: $label);

        if ($titles === []) {
            $this->report->warn("{$label}: sarlavha yo'q, slug ishlatildi");
        }

        return $this->save($section, $model, $row, [
            'slug' => $this->uniqueSlug($slug, $model, $label),
            'title' => $titles ?: [config('locales.default') => $slug],
            'content' => $this->text->translations($translations, 'content', html: true, label: $label),
            'is_published' => (int) $row->status === 1,
            'published_at' => $this->date($row->published_at ?? $row->created_at),
            ...$extra,
        ]);
    }

    private function uniqueSlug(string $slug, Model $model, string $label): string
    {
        $candidate = $slug;

        for ($suffix = 2; $this->slugTaken($candidate, $model); $suffix++) {
            $candidate = Str::limit($slug, 245, '')."-{$suffix}";
        }

        if ($candidate !== $slug) {
            $this->report->warn("{$label}: slug takrorlangan, \"{$candidate}\" deb saqlandi");
        }

        return $candidate;
    }

    private function slugTaken(string $slug, Model $model): bool
    {
        foreach ([Page::class, Post::class] as $class) {
            $query = $class::where('slug', $slug);

            if ($model->exists && $model instanceof $class) {
                $query->whereKeyNot($model->getKey());
            }

            if ($query->exists()) {
                return true;
            }
        }

        return false;
    }

    private function importCover(Post $post, string $thumbnail): void
    {
        $source = $this->files->original((string) preg_replace('~^(?:https?:)?//(?:www\.)?agroxizmat\.uz~i', '', trim($thumbnail)));
        $current = $post->getFirstMedia('cover');

        if ($current?->getCustomProperty('legacy_url') === $source) {
            return;
        }

        $path = $this->files->import($source);

        if ($path === null || $this->dryRun) {
            return;
        }

        if (! in_array(Storage::disk('public')->mimeType($path), Post::IMAGE_TYPES, true)) {
            $this->report->warn("Yangilik #{$post->legacy_id}: muqova {$source} rasm turi mos emas");

            return;
        }

        $post->addMediaFromDisk($path, 'public')
            ->preservingOriginal()
            ->withCustomProperties(['legacy_url' => $source])
            ->toMediaCollection('cover');
    }

    private function importMenu(): void
    {
        $translations = $this->langRows('menu_link_lang', 'link_id');
        $rows = $this->legacy->table('menu_link')->whereIn('menu_id', array_keys(self::MENUS))
            ->orderBy('order')->orderBy('id')->get()->keyBy('id');

        // Ota band farzandidan oldin yaratilishi kerak.
        [$roots, $children] = $rows->values()->partition(fn (object $row): bool => blank($row->parent_id));

        foreach ($roots->concat($children)->values() as $sort => $row) {
            $label = "Menyu \"{$row->id}\"";
            $parent = null;

            if (filled($row->parent_id)) {
                $root = $this->menuRoot($rows, $row);

                if ($root === null) {
                    $this->report->count('Menyu', "o'tkazib yuborilgan");
                    $this->report->warn("{$label}: ota bandi \"{$row->parent_id}\" mavjud emas (eski saytda ham ko'rinmagan)");

                    continue;
                }

                if ($root->id !== $row->parent_id) {
                    $this->report->warn("{$label}: uchinchi daraja, \"{$root->id}\" ostiga ko'chirildi");
                }

                $parent = MenuItem::firstWhere('legacy_id', $root->id);
            }

            $url = $this->text->menuUrl($row->link);

            if (! preg_match(MenuItem::URL_PATTERN, $url)) {
                $this->report->warn("{$label}: havola \"{$url}\" yaroqsiz, # bilan almashtirildi");
                $url = '#';
            }

            $item = MenuItem::firstWhere('legacy_id', $row->id)
                ?? MenuItem::whereNull('legacy_id')->where('location', self::MENUS[$row->menu_id])
                    ->where('url', $url)->where('url', '!=', '#')->first()
                ?? new MenuItem;

            $this->save('Menyu', $item, $row, [
                'location' => self::MENUS[$row->menu_id],
                'parent_id' => $parent?->id,
                'label' => $this->text->translations($translations->get($row->id, []), 'label', label: $label)
                    ?: [config('locales.default') => $row->id],
                'url' => $url,
                'is_visible' => (bool) $row->alwaysVisible,
                'sort' => $sort,
            ], adopt: $item->exists && $item->legacy_id === null);
        }

        $this->reportDeadMenuLinks();
    }

    /** @param  Collection<string, object>  $rows */
    private function menuRoot(Collection $rows, object $row): ?object
    {
        for ($depth = 0; $depth < 10 && filled($row->parent_id); $depth++) {
            $row = $rows->get($row->parent_id);

            if ($row === null) {
                return null;
            }
        }

        return blank($row->parent_id) ? $row : null;
    }

    private function reportDeadMenuLinks(): void
    {
        $categories = Category::pluck('slug')->map(fn (string $slug): string => "/category/{$slug}");
        $known = Page::pluck('slug')->concat(Post::pluck('slug'))->map(fn (string $slug): string => "/{$slug}")
            ->concat($categories)->concat(Branch::pluck('slug')->concat(DocumentSection::pluck('slug'))->concat(Service::pluck('slug'))->concat(UniqueContentSlug::RESERVED)->map(fn (string $slug): string => "/{$slug}"))->push('/')->map(fn (string $path): string => mb_strtolower($path))->flip();

        foreach (MenuItem::whereNotNull('legacy_id')->where('url', 'like', '/%')->get() as $item) {
            $path = mb_strtolower(rawurldecode((string) parse_url($item->url, PHP_URL_PATH)));

            if (! $known->has($path) && ! str_starts_with($path, '/uploads/')) {
                $this->report->warn("Menyu \"{$item->legacy_id}\": {$item->url} sahifasi yangi saytda hali yo'q");
            }
        }
    }

    /** Tashqi saytlar to'g'ridan-to'g'ri havola qilgan bo'lishi mumkin bo'lgan barcha asl fayllar. */
    private function importMediaLibrary(): void
    {
        foreach ($this->legacy->table('media')->orderBy('id')->pluck('url') as $url) {
            filled($url) && $this->files->import($url);
        }
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @param  bool  $adopt  yozuv seeder'dan olingan, vaqt taqqoslanmaydi
     */
    private function save(string $section, Model $model, object $row, array $attributes, bool $adopt = false): Model
    {
        $created = $this->date($row->created_at);
        $updated = $this->date($row->updated_at ?? $row->created_at);

        if ($model->exists && ! $adopt && ! $this->force && $model->updated_at?->gt($updated)) {
            $this->report->count($section, 'saqlab qolingan');

            return $model;
        }

        $isNew = ! $model->exists;
        $model->timestamps = false;
        // timestamps o'chirilganda bu ikki maydon Carbon'ga o'girilmaydi, shuning uchun baza formatida beriladi.
        $model->forceFill([
            ...$attributes,
            'legacy_id' => $row->id,
            'created_at' => $created->toDateTimeString(),
            'updated_at' => $updated->toDateTimeString(),
        ]);
        // Eski alifbodagi manba bazadagi yangi alifbo bilan solishtirilishi uchun saqlashdan oldin o'giriladi.
        method_exists($model, 'modernizeTranslations') && $model->modernizeTranslations();
        $changed = $this->hasChanges($model);
        ($isNew || $changed) && $model->save();
        $model->timestamps = true;

        $this->report->count($section, $isNew ? 'yangi' : ($changed ? 'yangilangan' : "o'zgarmagan"));

        return $model;
    }

    /** MySQL JSON kalitlarini qayta tartiblaydi, shuning uchun tarjimalar matn emas, massiv sifatida solishtiriladi. */
    private function hasChanges(Model $model): bool
    {
        foreach ($model->getDirty() as $key => $value) {
            $isJson = in_array($key, $model->translatable, true);

            if (! $isJson || json_decode((string) $value, true) != json_decode((string) $model->getRawOriginal($key), true)) {
                return true;
            }
        }

        return false;
    }

    /** @return Collection<int|string, Collection<int, object>> */
    private function langRows(string $table, string $key): Collection
    {
        return $this->legacy->table($table)->orderBy('id')->get()->groupBy($key);
    }

    private function date(?int $timestamp): Carbon
    {
        return $timestamp ? Carbon::createFromTimestamp($timestamp, config('app.timezone')) : now()->startOfSecond();
    }
}
