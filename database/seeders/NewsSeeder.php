<?php

namespace Database\Seeders;

use App\Legacy\ImportReport;
use App\Legacy\LegacyFiles;
use App\Legacy\LegacyText;
use App\Models\Category;
use App\Models\Post;
use App\Rules\UniqueContentSlug;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

/**
 * agroxizmat.uz saytidan 2026-12-22 kuni yig'ilgan yangiliklar: php artisan db:seed --class=NewsSeeder.
 * Slug bo'yicha mavjud yangilikka tegmaydi, shuning uchun uzilib qolsa qayta ishga tushirish mumkin.
 */
class NewsSeeder extends Seeder
{
    /** 2019-yilgi nusxadagi soxta yangiliklar: o'chirilmaydi, faqat yashiriladi. */
    private const PLACEHOLDER = '/lorem ipsum|voluptat|suspendisse|pellentesque|repellat|integer id ullamcorper|proin eget/i';

    public function run(): void
    {
        $report = new ImportReport;
        $files = new LegacyFiles(config('legacy.uploads_path'), $report, extraRoot: database_path('data/uploads'));
        $text = new LegacyText($files, $report);
        $category = Category::firstWhere('slug', 'news');
        $rows = json_decode(file_get_contents(database_path('data/news.json')), true, flags: JSON_THROW_ON_ERROR);
        $created = 0;

        foreach ($rows as $index => $row) {
            if (Validator::make($row, ['slug' => new UniqueContentSlug])->fails()) {
                continue;
            }

            DB::transaction(function () use ($row, $index, $rows, $files, $text, $category): void {
                $post = Post::create([
                    'category_id' => $category?->id,
                    'slug' => $row['slug'],
                    'title' => $row['title'],
                    'content' => array_map(fn (string $html): string => $text->html($html, $row['slug']), $row['content']),
                    'is_published' => true,
                    // Soniyalar bir kunlik yangiliklarning saytdagi tartibini saqlaydi.
                    'published_at' => Carbon::parse($row['date'].' 09:00')->addSeconds(count($rows) - $index),
                ]);

                $path = $row['cover'] ? $files->import($files->original($row['cover'])) : null;

                if ($path && in_array(Storage::disk('public')->mimeType($path), Post::IMAGE_TYPES, true)) {
                    $post->addMediaFromDisk($path, 'public')->preservingOriginal()->toMediaCollection('cover');
                }
            });
            $created++;
        }

        $this->clearPlaceholderDescriptions();
        $hidden = $created ? $this->hidePlaceholders(array_column($rows, 'slug')) : 0;
        $this->command?->info("Yangi yangiliklar: {$created}, yashirilgan soxta yozuvlar: {$hidden}");

        foreach (array_unique($report->warnings) as $warning) {
            $this->command?->warn($warning);
        }
    }

    /** @param  list<string>  $imported */
    private function hidePlaceholders(array $imported): int
    {
        return Post::where('is_published', true)->whereNotIn('slug', $imported)->get()
            ->filter(fn (Post $post): bool => preg_match(self::PLACEHOLDER, implode(' ', $post->getTranslations('title'))) === 1)
            ->each(fn (Post $post) => $post->update(['is_published' => false]))
            ->count();
    }

    private function clearPlaceholderDescriptions(): void
    {
        Category::all()
            ->filter(fn (Category $category): bool => preg_match(self::PLACEHOLDER, implode(' ', $category->getTranslations('description'))) === 1)
            ->each(fn (Category $category) => $category->replaceTranslations('description', [])->save());
    }
}
