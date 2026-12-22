<?php

namespace Database\Seeders;

use App\Enums\MenuLocation;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Slide;
use App\Rules\UniqueContentSlug;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Validator;

/** Bosh sahifa slaydlari va foydali havolalari: php artisan db:seed --class=HomeSeeder. Bir marta to'ldiradi. */
class HomeSeeder extends Seeder
{
    private const LINKS = [
        'https://president.uz' => ['Ўзбекистон Республикаси Президентининг расмий веб-сайти', 'O‘zbekiston Respublikasi Prezidentining rasmiy veb-sayti', 'Официальный веб-сайт Президента Республики Узбекистан', 'Official website of the President of the Republic of Uzbekistan'],
        'https://gov.uz' => ['Ўзбекистон Республикаси ҳукумат портали', 'O‘zbekiston Respublikasi hukumat portali', 'Правительственный портал Республики Узбекистан', 'Government portal of the Republic of Uzbekistan'],
        'https://parliament.gov.uz' => ['Ўзбекистон Республикаси Олий Мажлисининг Қонунчилик палатаси', 'O‘zbekiston Respublikasi Oliy Majlisining Qonunchilik palatasi', 'Законодательная палата Олий Мажлиса Республики Узбекистан', 'Legislative Chamber of the Oliy Majlis'],
        'https://senat.uz' => ['Ўзбекистон Республикаси Олий Мажлисининг Сенати', 'O‘zbekiston Respublikasi Oliy Majlisining Senati', 'Сенат Олий Мажлиса Республики Узбекистан', 'Senate of the Oliy Majlis'],
        'https://regulation.gov.uz' => ['Норматив-ҳуқуқий ҳужжатлар лойиҳалари муҳокамаси портали', 'Normativ-huquqiy hujjatlar loyihalari muhokamasi portali', 'Портал обсуждения проектов нормативно-правовых документов', 'Portal for discussing draft legal acts'],
        'https://my.gov.uz' => ['Ягона интерактив давлат хизматлари портали', 'Yagona interaktiv davlat xizmatlari portali', 'Единый портал интерактивных государственных услуг', 'Single Portal of Interactive Public Services'],
    ];

    public function run(): void
    {
        if (Slide::exists() || MenuItem::where('location', MenuLocation::Links)->exists()) {
            $this->command?->warn("Bosh sahifa allaqachon to'ldirilgan, hech narsa o'zgartirilmadi.");

            return;
        }

        foreach (glob(database_path('data/slides/*.jpg')) as $sort => $file) {
            Slide::create(['sort' => $sort + 1])->addMedia($file)->preservingOriginal()->toMediaCollection('image');
        }

        $locales = array_keys(config('locales.supported'));
        $sort = 0;

        foreach (self::LINKS as $url => $labels) {
            MenuItem::create(['location' => MenuLocation::Links, 'url' => $url, 'label' => array_combine($locales, $labels), 'sort' => ++$sort]);
        }

        $this->president($locales);
    }

    /** @param  list<string>  $locales */
    private function president(array $locales): void
    {
        if (Validator::make(['slug' => 'president'], ['slug' => new UniqueContentSlug])->fails()) {
            return;
        }

        $link = fn (string $text): string => '<p><a href="https://president.uz/uz/lists/view/4057">'.$text.'</a> (29.12.2020)</p>';

        Page::create([
            'slug' => 'president',
            'title' => array_combine($locales, ['Президент Мурожаатномаси', 'Prezident Murojaatnomasi', 'Послание Президента', 'Address of the President']),
            'content' => array_combine($locales, [
                $link('Ўзбекистон Республикаси Президенти Шавкат Мирзиёевнинг Олий Мажлисга Мурожаатномаси'),
                $link('O‘zbekiston Respublikasi Prezidenti Shavkat Mirziyoyevning Oliy Majlisga Murojaatnomasi'),
                $link('Послание Президента Республики Узбекистан Шавката Мирзиёева Олий Мажлису'),
                $link('Address of President Shavkat Mirziyoyev to the Oliy Majlis'),
            ]),
            'is_published' => true,
            'published_at' => now(),
        ]);
    }
}
