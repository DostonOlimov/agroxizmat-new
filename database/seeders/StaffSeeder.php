<?php

namespace Database\Seeders;

use App\Legacy\ImportReport;
use App\Legacy\LegacyFiles;
use App\Models\Branch;
use App\Models\Employee;
use App\Models\MenuItem;
use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\HasMedia;

/**
 * Rahbariyat va filiallarni eski saytdagi ochiq ma'lumotlar bilan bir marta to'ldiradi:
 * php artisan db:seed --class=StaffSeeder
 */
class StaffSeeder extends Seeder
{
    private const HOURS = [
        'uz-UZ' => 'Душанба–жума, 9:00–18:00', 'oz-OZ' => 'Dushanba–juma, 9:00–18:00',
        'ru-RU' => 'Понедельник–пятница, 9:00–18:00', 'en' => 'Monday–Friday, 9:00–18:00',
    ];

    private const HEAD = [
        'uz-UZ' => 'Филиал бошлиғи', 'oz-OZ' => 'Filial boshlig‘i', 'ru-RU' => 'Начальник филиала', 'en' => 'Head of the branch',
    ];

    private const ACTING_HEAD = [
        'uz-UZ' => 'Филиал бошлиғи в.б.', 'oz-OZ' => 'Filial boshlig‘i v.b.', 'ru-RU' => 'И. о. начальника филиала', 'en' => 'Acting head of the branch',
    ];

    public function run(): void
    {
        if (Branch::exists() || Employee::exists()) {
            $this->command?->warn("Rahbariyat yoki filiallar allaqachon kiritilgan, hech narsa o'zgartirilmadi.");

            return;
        }

        $data = require database_path('data/staff.php');
        $report = new ImportReport;
        $files = new LegacyFiles(config('legacy.uploads_path'), $report);

        DB::transaction(function () use ($data, $files): void {
            foreach ($data['leaders'] as $sort => $leader) {
                $employee = Employee::create([...collect($leader)->except('photo')->all(), 'sort' => $sort]);
                $this->attach($employee, 'photo', $leader['photo'], $files);
            }

            foreach ($data['branches'] as $sort => $row) {
                $branch = Branch::create([...collect($row)->except(['building', 'head'])->all(), 'working_hours' => self::HOURS, 'sort' => $sort]);
                $this->attach($branch, 'building', $row['building'], $files);

                $head = $branch->employees()->create([
                    'name' => $row['head']['name'],
                    'position' => $row['head']['acting'] ? self::ACTING_HEAD : self::HEAD,
                ]);
                $this->attach($head, 'photo', $row['head']['photo'], $files);
            }

            // 2019-yilgi menyuda bu bandlar "#" edi.
            foreach (['rukovodstvo' => '/rukovodstvo', 'regionalnye-filialy' => '/hududif-filliallar'] as $legacyId => $url) {
                MenuItem::where('legacy_id', $legacyId)->where('url', '#')->first()?->update(['url' => $url]);
            }
        });

        foreach ($report->warnings as $warning) {
            $this->command?->warn($warning);
        }
    }

    private function attach(HasMedia $model, string $collection, ?string $url, LegacyFiles $files): void
    {
        if ($url === null || ! $files->available() || ($path = $files->import($url)) === null) {
            return;
        }

        if (in_array(Storage::disk('public')->mimeType($path), Post::IMAGE_TYPES, true)) {
            $model->addMediaFromDisk($path, 'public')->preservingOriginal()->toMediaCollection($collection);
        }
    }
}
