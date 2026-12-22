<?php

namespace Database\Seeders;

use App\Enums\MenuLocation;
use App\Legacy\ImportReport;
use App\Legacy\LegacyFiles;
use App\Models\DocumentSection;
use App\Models\Employee;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Post;
use App\Rules\UniqueContentSlug;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

/**
 * "Markaz haqida" sahifalari, bo'lim boshliqlari va menyuni bir marta to'ldiradi:
 * php artisan db:seed --class=AboutSeeder (legacy:import va boshqa seeder'lardan keyin).
 */
class AboutSeeder extends Seeder
{
    /** 2019-yilgi nusxadagi namuna matn belgilari. */
    private const PLACEHOLDER = '/Lorem ipsum|Pellentesque ut urna/';

    private const MENU_URLS = [
        'osnovnye-zadaci-i-funkcii' => ['#', '/asosij-vazifa-va-funksialar'],
        'organizacionnaa-struktura' => ['#', '/taskilij-tuzulma'],
        'o-nas' => ['/about2', '/maininfo'],
        'instagram' => ['#instagram', 'https://www.instagram.com/uzagroxizmat/'],
        '71-222-23-24' => ['#', 'tel:+998712448749'],
    ];

    /** Eski menyuda hech qayerga olib bormagan bandlar. */
    private const DEAD_ITEMS = ['statisticeskie-dannye' => '#', 'facebook' => '#facebook', 'google' => '#google', 'in' => '#in', 'twitter' => '#twitter'];

    private const SOCIAL = ['Telegram' => 'https://t.me/agromarkaz1', 'YouTube' => 'https://www.youtube.com/channel/UCO6wehbkWnIfroZeAanFoRg'];

    private ImportReport $report;

    private LegacyFiles $files;

    public function run(): void
    {
        if (Page::where('slug', 'maininfo')->exists()) {
            $this->command?->warn("\"Markaz haqida\" bo'limi allaqachon kiritilgan, hech narsa o'zgartirilmadi.");

            return;
        }

        $this->report = new ImportReport;
        $this->files = new LegacyFiles(config('legacy.uploads_path'), $this->report);
        $data = require database_path('data/about.php');

        DB::transaction(function () use ($data): void {
            $this->pages($data['pages']);
            $this->sections($data['sections']);
            $this->staff($data['staff']);
            $this->menu($data['menu_labels']);
        });

        foreach ($this->report->warnings as $warning) {
            $this->command?->warn($warning);
        }
    }

    private function pages(array $rows): void
    {
        foreach ($rows as $row) {
            $page = Page::firstWhere('slug', $row['slug']);

            if ($page && $this->isPlaceholder($page)) {
                $page->update([...$row, 'is_published' => true]);
            } elseif (Validator::make($row, ['slug' => new UniqueContentSlug])->fails()) {
                $this->report->warn("\"{$row['slug']}\" manzili band, sahifa yaratilmadi");
            } else {
                Page::create([...$row, 'is_published' => true, 'published_at' => now()]);
            }
        }

        Page::whereIn('slug', ['about2', 'lab'])->get()
            ->filter(fn (Page $page): bool => $this->isPlaceholder($page))
            ->each(fn (Page $page) => $page->update(['is_published' => false]));
    }

    private function isPlaceholder(Page $page): bool
    {
        return preg_match(self::PLACEHOLDER, implode(' ', $page->getTranslations('content'))) === 1;
    }

    private function sections(array $rows): void
    {
        $sort = (int) DocumentSection::max('sort');

        foreach ($rows as $row) {
            $section = DocumentSection::create([...collect($row)->except('documents')->all(), 'sort' => ++$sort]);

            foreach ($row['documents'] as $order => $item) {
                $path = $this->files->available() ? $this->files->import($item['file']) : null;
                $document = $section->documents()->create([
                    ...collect($item)->except('file')->all(), 'is_published' => $path !== null, 'sort' => $order + 1,
                ]);
                $path === null
                    ? $this->report->warn("\"{$document->title}\": fayli yo'q, chop etilmagan holda saqlandi")
                    : $document->addMediaFromDisk($path, 'public')->preservingOriginal()->toMediaCollection('file');
            }
        }
    }

    private function staff(array $rows): void
    {
        foreach ($rows as $sort => $row) {
            $employee = Employee::create([...collect($row)->except('photo')->all(), 'is_leader' => false, 'sort' => $sort + 1]);
            $path = isset($row['photo']) && $this->files->available() ? $this->files->import($row['photo']) : null;

            if ($path && in_array(Storage::disk('public')->mimeType($path), Post::IMAGE_TYPES, true)) {
                $employee->addMediaFromDisk($path, 'public')->preservingOriginal()->toMediaCollection('photo');
            }
        }
    }

    private function menu(array $labels): void
    {
        foreach ($labels as $legacyId => $label) {
            MenuItem::firstWhere('legacy_id', $legacyId)?->update(['label' => $label]);
        }

        foreach (self::MENU_URLS as $legacyId => [$old, $new]) {
            MenuItem::where('legacy_id', $legacyId)->where('url', $old)->first()?->update([
                'url' => $new,
                ...(str_starts_with($new, 'tel:') ? ['label' => $this->sameLabel('+998 71 244-87-49')] : []),
            ]);
        }

        foreach (self::DEAD_ITEMS as $legacyId => $url) {
            MenuItem::where('legacy_id', $legacyId)->where('url', $url)->first()?->update(['is_visible' => false]);
        }

        foreach (self::SOCIAL as $label => $url) {
            MenuItem::firstOrCreate(['location' => MenuLocation::Social, 'url' => $url], ['label' => $this->sameLabel($label), 'sort' => 100]);
        }

        if ($parent = MenuItem::firstWhere('legacy_id', 'o-centre')) {
            $sort = (int) MenuItem::where('parent_id', $parent->id)->max('sort');
            $departments = collect(config('locales.supported'))->map(fn ($name, string $locale): string => __('site.departments', locale: $locale))->all();
            $this->child($parent, '/maininfo', Page::firstWhere('slug', 'maininfo')?->getTranslations('title'), 0);
            $this->child($parent, '/centeroffice', $departments, ++$sort);
            $this->child($parent, '/financing', Page::firstWhere('slug', 'financing')?->getTranslations('title'), ++$sort);
            $this->child($parent, '/vacancy', DocumentSection::firstWhere('slug', 'vacancy')?->getTranslations('title'), ++$sort);
        }
    }

    /** @param  ?array<string, string>  $label  sahifa topilmasa null */
    private function child(MenuItem $parent, string $url, ?array $label, int $sort): void
    {
        $label && MenuItem::firstOrCreate(
            ['parent_id' => $parent->id, 'url' => $url],
            ['location' => MenuLocation::Main, 'label' => $label, 'sort' => $sort],
        );
    }

    /** @return array<string, string> */
    private function sameLabel(string $label): array
    {
        return array_fill_keys(array_keys(config('locales.supported')), $label);
    }
}
