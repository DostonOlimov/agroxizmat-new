<?php

namespace App\Console\Commands;

use App\Legacy\ImportReport;
use App\Legacy\LegacyFiles;
use App\Legacy\LegacyImporter;
use App\Legacy\LegacyText;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Support\ActivityLogStatus;

#[Signature('legacy:import
    {--dry-run : Hech narsa yozmasdan hisobot chiqaradi}
    {--force : Yangi panelda tahrirlangan yozuvlarni ham eski matn bilan almashtiradi}')]
#[Description('Eski Yee CMS saytidan kategoriya, sahifa, yangilik, menyu va fayllarni ko\'chiradi')]
class ImportLegacy extends Command
{
    public function handle(ActivityLogStatus $activityLog): int
    {
        $legacy = config('database.connections.legacy');
        $target = DB::connection()->getConfig();

        if ($legacy['database'] === $target['database'] && $legacy['host'] === ($target['host'] ?? null)) {
            $this->error('Eski va yangi baza bir xil. LEGACY_DB_DATABASE sozlamasini tekshiring.');

            return self::FAILURE;
        }

        $dryRun = (bool) $this->option('dry-run');
        $report = new ImportReport;
        $files = new LegacyFiles(config('legacy.uploads_path'), $report, $dryRun);

        if (! $files->available()) {
            $this->error('Eski uploads papkasi topilmadi: '.config('legacy.uploads_path'));

            return self::FAILURE;
        }

        $importer = new LegacyImporter($files, new LegacyText($files, $report), $report, $dryRun, (bool) $this->option('force'));

        $activityLog->disable();
        DB::beginTransaction();

        try {
            $importer->run();
            $dryRun ? DB::rollBack() : DB::commit();
        } catch (\Throwable $exception) {
            DB::rollBack();

            throw $exception;
        } finally {
            $activityLog->enable();
        }

        $this->table(["Bo'lim", 'Natija'], collect($report->counts)->map(fn (array $counts, string $section): array => [
            $section, collect($counts)->map(fn (int $count, string $result): string => "{$result}: {$count}")->implode(', '),
        ])->values()->all());

        foreach ($report->warnings as $warning) {
            $this->line("<comment>!</comment> {$warning}");
        }

        $this->info($dryRun ? 'Sinov rejimi: hech narsa saqlanmadi.' : 'Import tugadi.');

        return self::SUCCESS;
    }
}
