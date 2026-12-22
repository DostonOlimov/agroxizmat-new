<?php

namespace Database\Seeders;

use App\Legacy\ImportReport;
use App\Legacy\LegacyFiles;
use App\Models\DocumentSection;
use App\Models\MenuItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Hujjat bo'limlarini eski saytdagi ochiq hujjatlar bilan bir marta to'ldiradi:
 * php artisan db:seed --class=DocumentSeeder
 */
class DocumentSeeder extends Seeder
{
    /** 2019-yilgi menyu bandi => [eski manzil, yangi manzil]. */
    private const MENU = [
        'normativnye-dokumenty' => ['/category/document', '/documents'],
        'polozenie-centra' => ['#', '/polozenie-centra'],
        'doklady-rukovodstva' => ['#', '/reports'],
        'zakony' => ['#', '/konunlar'],
        'ukazy-i-postanovlenia-prezidenta' => ['#', '/prizident-farmon-va-bujruklari'],
        'ukazy-i-postanovlenia-pravitelstva' => ['#', '/hukumat-karor'],
        'normativnye-dokumenty-po-sertifikac' => ['#', '/documents'],
    ];

    public function run(): void
    {
        if (DocumentSection::exists()) {
            $this->command?->warn("Hujjat bo'limlari allaqachon kiritilgan, hech narsa o'zgartirilmadi.");

            return;
        }

        $report = new ImportReport;
        $files = new LegacyFiles(config('legacy.uploads_path'), $report);

        DB::transaction(function () use ($files, $report): void {
            foreach (require database_path('data/documents.php') as $sort => $row) {
                $section = DocumentSection::create([...collect($row)->except('documents')->all(), 'sort' => $sort + 1]);

                foreach ($row['documents'] as $order => $item) {
                    $path = isset($item['file']) && $files->available() ? $files->import($item['file']) : null;
                    $document = $section->documents()->create([
                        'is_published' => ! isset($item['file']) || $path !== null,
                        ...collect($item)->except('file')->all(),
                        'sort' => $order + 1,
                    ]);

                    if ($path !== null) {
                        $document->addMediaFromDisk($path, 'public')->preservingOriginal()->toMediaCollection('file');
                    } elseif (isset($item['file'])) {
                        $report->warn("\"{$document->title}\": fayli yo'q, chop etilmagan holda saqlandi");
                    }
                }
            }

            foreach (self::MENU as $legacyId => [$old, $new]) {
                MenuItem::where('legacy_id', $legacyId)->where('url', $old)->first()?->update(['url' => $new]);
            }
        });

        foreach ($report->warnings as $warning) {
            $this->command?->warn($warning);
        }
    }
}
