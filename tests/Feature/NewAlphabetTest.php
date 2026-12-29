<?php

namespace Tests\Feature;

use App\Models\Concerns\UsesNewAlphabet;
use App\Models\Document;
use App\Models\Post;
use App\Support\UzbekLatin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Spatie\Translatable\HasTranslations;
use Tests\TestCase;

class NewAlphabetTest extends TestCase
{
    use RefreshDatabase;

    private const MIGRATION = 'migrations/2026_12_29_090000_convert_uzbek_latin_to_new_alphabet.php';

    /** @return array<string, array{string, string}> */
    public static function texts(): array
    {
        return [
            'apostrof turlari' => ["O‘zbek o'g`il G’alla oʻt oʼt", 'Özbek öğil Ğalla öt öt'],
            'bosh harflar' => ['SHAHAR Shahar CHORA MCHJ', 'ŞAHAR Şahar ÇORA MÇJ'],
            'tutuq belgisi qoladi' => ['ma’lumot, san’at, mo‘’tabar', 'ma’lumot, san’at, mö’tabar'],
            'teg va havola' => [
                '<a href="/chop/shakl" title="sh">Shu</a>&shy; https://t.me/shchi info.ish@agro.uz chek.uz',
                '<a href="/chop/shakl" title="sh">Şu</a>&shy; https://t.me/shchi info.ish@agro.uz chek.uz',
            ],
            'HTML apostrof' => ['bo&#039;lim &#34;Ish&#34;', 'bölim &#34;Iş&#34;'],
            'teg bilan ajralgan harf' => ['<b>O</b>’zbek, <i>ko</i>‘<i>rish</i>, <b>to</b> ’', '<b>Ö</b>zbek, <i>kö</i><i>riş</i>, <b>to</b> ’'],
            'chet el nomi' => ['Cotton Research va “SGS Tashkent Ltd” Toshkent', 'Cotton Research va “SGS Tashkent Ltd” Toşkent'],
        ];
    }

    #[DataProvider('texts')]
    public function test_text_is_converted_once(string $old, string $new): void
    {
        $this->assertSame($new, UzbekLatin::modernize($old));
        $this->assertSame($new, UzbekLatin::modernize($new));
    }

    public function test_migration_converts_only_latin_uzbek_translations(): void
    {
        $post = Post::withoutEvents(fn (): Post => Post::factory()->create([
            'title' => ['uz-UZ' => 'Очиқ (O‘z DSt)', 'oz-OZ' => 'Ochiq yig‘ilish', 'en' => 'Cash show'],
            'content' => ['en' => '<p>Fresh</p>'],
        ]));
        $before = DB::table('posts')->find($post->id);

        (require database_path(self::MIGRATION))->up();

        $after = DB::table('posts')->find($post->id);
        $this->assertSame(['uz-UZ' => 'Очиқ (Öz DSt)', 'oz-OZ' => 'Oçiq yiğiliş', 'en' => 'Cash show'], json_decode($after->title, true));
        $this->assertSame([$before->content, $before->slug, $before->updated_at], [$after->content, $after->slug, $after->updated_at]);
    }

    public function test_saving_converts_uzbek_text_but_not_other_languages_or_urls(): void
    {
        $document = Document::factory()->create([
            'title' => ['uz-UZ' => 'Очиқ (O‘z DSt)', 'oz-OZ' => 'Ochiq hujjat', 'en' => 'Cash show'],
            'url' => ['oz-OZ' => '/storage/shartnoma.pdf'],
        ]);
        $document->fresh()->setTranslation('title', 'oz-OZ', "Yangi bo'lim")->save();

        $document = $document->fresh();
        $this->assertEquals(['uz-UZ' => 'Очиқ (Öz DSt)', 'oz-OZ' => 'Yangi bölim', 'en' => 'Cash show'], $document->getTranslations('title'));
        $this->assertSame('/storage/shartnoma.pdf', $document->getTranslation('url', 'oz-OZ'));
    }

    public function test_every_translatable_model_converts_on_save(): void
    {
        foreach (glob(app_path('Models/*.php')) as $file) {
            $traits = class_uses_recursive('App\\Models\\'.basename($file, '.php'));

            $this->assertSame(isset($traits[HasTranslations::class]), isset($traits[UsesNewAlphabet::class]), $file);
        }
    }

    public function test_search_accepts_old_and_new_spelling(): void
    {
        Post::factory()->create(['title' => ['oz-OZ' => 'Oçiq yiğiliş']]);

        foreach (['yig‘ilish', "yig'ilish", 'yiğiliş'] as $query) {
            $this->get('/oz-OZ/search?q='.urlencode($query))->assertOk()->assertSee('Oçiq yiğiliş');
        }
    }

    public function test_package_translations_use_new_alphabet(): void
    {
        $this->assertSame('Öçiriş', __('filament-actions::delete.single.label', locale: 'uz'));
        $this->assertSame('Delete', __('filament-actions::delete.single.label', locale: 'en'));
    }

    public function test_slug_keeps_sh_and_ch(): void
    {
        $this->assertSame('Ochiq yigilish, ozbek', UzbekLatin::toAscii('Oçiq yiğiliş, özbek'));
    }
}
