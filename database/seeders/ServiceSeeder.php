<?php

namespace Database\Seeders;

use App\Enums\MenuLocation;
use App\Legacy\ImportReport;
use App\Legacy\LegacyFiles;
use App\Legacy\LegacyText;
use App\Models\Album;
use App\Models\DocumentSection;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Service;
use App\Models\Video;
use App\Rules\UniqueContentSlug;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Spatie\MediaLibrary\HasMedia;

/**
 * Xizmatlar, "Faoliyat" sahifalari va galereyani eski saytdagi ma'lumot bilan bir marta to'ldiradi:
 * php artisan db:seed --class=ServiceSeeder (DocumentSeeder'dan keyin).
 */
class ServiceSeeder extends Seeder
{
    /** 2019-yilgi menyuda "#" bo'lib turgan band => yangi manzil. */
    private const MENU = [
        'fotogalerea' => '/album',
        'videogalerea' => '/video',
        'uslugi-po-sertifikacii-hlopka-i-hlopko-volokna' => '/pahta-va-pahta-tolasini-sertifikatlas-hizmatlari',
        'uslugi-po-sertifikacii-zerna-zernobobovyh' => '/uslugi-po-sertifikacii-zerna-zernobobovyh-i-produktov-ih-pererabotki',
        'uslugi-po-sertifikacii-seman-selskohozajstvennyh-kultur' => '/uslugi-po-sertifikacii-seman-selskohozajstvennyh-kultur',
    ];

    /** Ota band => shu bandga qo'shiladigan sahifalar. */
    private const SUBMENU = [
        'deatelnost-centra' => ['tenders', 'xaridlar', 'jaxonbank', 'anticorruption'],
        'uslugi-centra' => ['davlat-xizmatlari', 'portal', 'blanka', 'onlayndogovora', 'sertificates', 'uchenbiy'],
    ];

    private ImportReport $report;

    private LegacyFiles $files;

    public function run(): void
    {
        if (Service::exists() || Album::exists() || Video::exists()) {
            $this->command?->warn("Xizmatlar yoki galereya allaqachon kiritilgan, hech narsa o'zgartirilmadi.");

            return;
        }

        $this->report = new ImportReport;
        $this->files = new LegacyFiles(config('legacy.uploads_path'), $this->report);
        $data = require database_path('data/services.php');

        DB::transaction(function () use ($data): void {
            $this->sections($data['sections']);
            $this->services($data['services']);
            $this->pages($data['pages']);
            $this->gallery($data['albums'], $data['videos']);
            $this->menu();
        });

        foreach ($this->report->warnings as $warning) {
            $this->command?->warn($warning);
        }
    }

    private function sections(array $rows): void
    {
        $sort = (int) DocumentSection::max('sort');

        foreach ($rows as $row) {
            $section = DocumentSection::create([...collect($row)->except('documents')->all(), 'sort' => ++$sort]);

            foreach ($row['documents'] as $order => $item) {
                $path = $this->import($item['file']);
                $document = $section->documents()->create([
                    ...collect($item)->except('file')->all(), 'is_published' => $path !== null, 'sort' => $order + 1,
                ]);
                $path === null
                    ? $this->report->warn("\"{$document->title}\": fayli yo'q, chop etilmagan holda saqlandi")
                    : $this->attach($document, $path, 'file');
            }
        }
    }

    private function services(array $rows): void
    {
        $sections = DocumentSection::pluck('id', 'slug');

        foreach ($rows as $sort => $row) {
            $service = Service::create([
                ...collect($row)->except('documents', 'norms', 'prices')->all(),
                'content' => $this->html($row['content'], $row['slug']),
                'document_section_id' => $sections->get($row['documents']),
                'norms_section_id' => $sections->get($row['norms']),
                'sort' => $sort + 1,
            ]);

            foreach ($row['prices'] as $order => $price) {
                $service->prices()->create([...$price, 'sort' => $order + 1]);
            }
        }
    }

    private function pages(array $rows): void
    {
        foreach ($rows as $row) {
            if (Validator::make($row, ['slug' => new UniqueContentSlug])->fails()) {
                $this->report->warn("\"{$row['slug']}\" manzili band, sahifa yaratilmadi");

                continue;
            }

            Page::create([...$row, 'content' => $this->html($row['content'], $row['slug']), 'is_published' => true, 'published_at' => now()]);
        }
    }

    private function gallery(array $albums, array $videos): void
    {
        foreach ($albums as $sort => $row) {
            $album = Album::create(['title' => $row['title'], 'sort' => $sort + 1]);
            array_map(fn (string $file) => $this->attach($album, $this->import($file), 'photos'), $row['photos']);
        }

        foreach ($videos as $sort => $row) {
            $video = Video::create(['title' => $row['title'], 'url' => $row['url'], 'sort' => $sort + 1]);
            $this->attach($video, $this->import($row['cover']), 'cover');
        }
    }

    private function menu(): void
    {
        $services = Service::all()->keyBy(fn (Service $service): string => "/{$service->slug}");

        foreach (self::MENU as $legacyId => $url) {
            $item = MenuItem::where('legacy_id', $legacyId)->where('url', '#')->first();
            // Eski menyuda xizmat nomlari barcha tillarda ruscha yozilgan edi.
            $item?->update(['url' => $url, ...($services->has($url) ? ['label' => $services[$url]->getTranslations('title')] : [])]);
        }

        foreach (self::SUBMENU as $legacyId => $slugs) {
            $parent = MenuItem::firstWhere('legacy_id', $legacyId);

            if ($parent === null) {
                continue;
            }

            $sort = (int) MenuItem::where('parent_id', $parent->id)->max('sort');

            if ($legacyId === 'uslugi-centra') {
                $this->menuItem($parent, '/service', collect(config('locales.supported'))->map(fn ($name, string $locale): string => __('site.all_services', locale: $locale))->all(), 0);
            }

            foreach ($slugs as $slug) {
                $target = Page::firstWhere('slug', $slug) ?? DocumentSection::firstWhere('slug', $slug);
                $target && $this->menuItem($parent, "/{$slug}", $target->getTranslations('title'), ++$sort);
            }
        }
    }

    private function menuItem(MenuItem $parent, string $url, array $label, int $sort): void
    {
        MenuItem::firstOrCreate(
            ['parent_id' => $parent->id, 'url' => $url],
            ['location' => MenuLocation::Main, 'label' => $label, 'sort' => $sort],
        );
    }

    private function import(string $file): ?string
    {
        return $this->files->available() ? $this->files->import($file) : null;
    }

    private function attach(HasMedia $model, ?string $path, string $collection): void
    {
        $path && $model->addMediaFromDisk($path, 'public')->preservingOriginal()->toMediaCollection($collection);
    }

    /** @return array<string, string> fayl va rasmlar ko'chirilib, havolalari yangilangan matn */
    private function html(array $translations, string $slug): array
    {
        $text = new LegacyText($this->files, $this->report);

        return collect($translations)->map(fn (string $html, string $locale): string => $text->html($html, "{$slug} [{$locale}]"))->all();
    }
}
