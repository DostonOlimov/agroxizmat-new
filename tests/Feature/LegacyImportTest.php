<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Post;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class LegacyImportTest extends TestCase
{
    use RefreshDatabase;

    private string $uploads;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);
        Storage::fake('public');

        $this->uploads = storage_path('framework/testing/legacy-'.Str::random(8));
        File::ensureDirectoryExists("{$this->uploads}/2019/05");
        config(['legacy.uploads_path' => $this->uploads]);
        config(['database.connections.legacy' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '', 'host' => 'legacy']]);
        DB::purge('legacy');
        $this->createLegacySchema();
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->uploads);
        parent::tearDown();
    }

    private function createLegacySchema(): void
    {
        $schema = Schema::connection('legacy');
        foreach (['page', 'post', 'post_category'] as $name) {
            $schema->create($name, function (Blueprint $table) {
                $table->integer('id');
                $table->string('slug');
                $table->integer('status')->default(1);
                $table->integer('visible')->default(1);
                $table->integer('depth')->default(1);
                $table->integer('left_border')->default(0);
                $table->integer('category_id')->nullable();
                $table->string('thumbnail')->nullable();
                foreach (['published_at', 'created_at', 'updated_at'] as $column) {
                    $table->integer($column)->nullable()->default(1558243933);
                }
            });
        }
        foreach (['page_lang' => 'page_id', 'post_lang' => 'post_id', 'post_category_lang' => 'post_category_id', 'menu_link_lang' => 'link_id'] as $name => $key) {
            $schema->create($name, function (Blueprint $table) use ($key) {
                $table->increments('id');
                $table->string($key);
                $table->string('language');
                foreach (['title', 'content', 'description', 'label'] as $column) {
                    $table->text($column)->nullable();
                }
            });
        }
        $schema->create('menu_link', function (Blueprint $table) {
            $table->string('id');
            $table->string('menu_id')->default('main-menu');
            $table->string('link')->nullable();
            $table->string('parent_id')->default('');
            $table->integer('alwaysVisible')->default(1);
            $table->integer('order')->default(0);
            $table->integer('created_at')->default(1558243933);
            $table->integer('updated_at')->default(1558243933);
        });
        $schema->create('media', function (Blueprint $table) {
            $table->increments('id');
            $table->string('url');
        });
    }

    private function legacy(string $table, array $row): void
    {
        DB::connection('legacy')->table($table)->insert($row);
    }

    private function legacyPage(int $id, string $slug, array $titles, string $content = ''): void
    {
        $this->legacy('page', ['id' => $id, 'slug' => $slug]);
        foreach ($titles as $language => $title) {
            $this->legacy('page_lang', ['page_id' => $id, 'language' => $language, 'title' => $title, 'content' => $content]);
        }
    }

    private function image(string $name, string $suffix = ''): void
    {
        $image = imagecreatetruecolor(80, 60);
        imagejpeg($image, "{$this->uploads}/2019/05/{$name}");
        file_put_contents("{$this->uploads}/2019/05/{$name}", $suffix, FILE_APPEND);
    }

    public function test_language_codes_are_normalised_and_empty_translations_dropped(): void
    {
        $this->legacyPage(1, 'about', ['en-US' => 'About', 'уз' => 'Биз ҳақимизда', 'oz' => 'Biz', 'oz-OZ' => 'Biz haqimizda', 'ru-RU' => '']);
        $this->artisan('legacy:import')->assertSuccessful();

        $this->assertEqualsCanonicalizing(
            ['en' => 'About', 'uz-UZ' => 'Биз ҳақимизда', 'oz-OZ' => 'Biz haqimizda'],
            Page::firstWhere('slug', 'about')->getTranslations('title'),
        );
        $this->get('/ru-RU/about')->assertOk()->assertSee('Биз ҳақимизда');
    }

    public function test_rerun_creates_no_duplicates_and_keeps_local_edits_unless_forced(): void
    {
        $this->image('a.jpg');
        $this->legacyPage(1, 'about', ['uz-UZ' => 'Эски']);
        $this->legacy('post', ['id' => 5, 'slug' => 'yangilik', 'thumbnail' => '/uploads/2019/05/a.jpg']);
        $this->legacy('post_lang', ['post_id' => 5, 'language' => 'uz-UZ', 'title' => 'Янгилик']);
        $this->legacy('post_lang', ['post_id' => 5, 'language' => 'oz-OZ', 'title' => 'Yangi bo‘lim ochildi']);

        $this->artisan('legacy:import')->assertSuccessful();
        $this->artisan('legacy:import')->expectsOutputToContain("o'zgarmagan: 1")->doesntExpectOutputToContain('yangilangan')->assertSuccessful();
        Page::first()->update(['title' => ['uz-UZ' => 'Таҳрирланган']]);
        $this->artisan('legacy:import')->assertSuccessful();

        $this->assertSame([1, 1], [Page::count(), Post::count()]);
        $this->assertDatabaseCount('media', 1);
        $this->assertSame('Таҳрирланган', Page::first()->getTranslation('title', 'uz-UZ'));

        $this->artisan('legacy:import --force')->assertSuccessful();
        $this->assertSame('Эски', Page::first()->getTranslation('title', 'uz-UZ'));
    }

    public function test_dry_run_writes_nothing(): void
    {
        $this->image('a.jpg');
        $this->legacyPage(1, 'about', ['uz-UZ' => 'X'], '<img src="/uploads/2019/05/a.jpg">');
        $this->artisan('legacy:import --dry-run')->assertSuccessful();

        $this->assertSame(0, Page::count());
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_html_is_cleaned_and_file_links_rewritten(): void
    {
        $this->image('a b.jpg', '<?php system($_GET[1]); ?>');
        $this->legacyPage(1, 'about', ['uz-UZ' => 'X'], '<p onclick="x()">Матн</p><script>evil()</script>'
            .'<img src="http://www.agroxizmat.uz/uploads/2019/05/a%20b.jpg"><a href="https://agroxizmat.uz/uz-UZ/plan?a=1&amp;b=2">r</a><a href="https://gov.uz/x">g</a>');
        $this->artisan('legacy:import')->expectsOutputToContain('skript topildi')->assertSuccessful();

        $html = Page::first()->getTranslation('content', 'uz-UZ');
        $this->assertStringContainsString('src="/storage/uploads/2019/05/a%20b.jpg"', $html);
        $this->assertStringContainsString('href="/uz-UZ/plan?a=1&amp;b=2"', $html);
        $this->assertStringContainsString('href="https://gov.uz/x"', $html);
        $this->assertStringNotContainsString('evil', $html);
        $this->assertStringNotContainsString('onclick', $html);
        $this->assertStringNotContainsString('<?php', Storage::disk('public')->get('uploads/2019/05/a b.jpg'));
        $this->get('/uploads/2019/05/a%20b.jpg')->assertStatus(301)->assertRedirect('/storage/uploads/2019/05/a%20b.jpg');
    }

    public function test_dangerous_files_are_rejected(): void
    {
        file_put_contents("{$this->uploads}/2019/05/sha512.php", '<?php echo 1;');
        file_put_contents("{$this->uploads}/2019/05/fake.jpg", '<?php echo 1;');
        file_put_contents("{$this->uploads}/2019/05/fake.pdf", '<?php echo 1;');
        foreach (['2019/05/sha512.php', '2019/05/fake.jpg', '2019/05/fake.pdf', '../'.basename(__FILE__), '../../../../.env'] as $path) {
            $this->legacy('media', ['url' => "/uploads/{$path}"]);
        }
        $this->artisan('legacy:import')->assertSuccessful();

        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_duplicate_and_reserved_slugs(): void
    {
        $this->legacyPage(1, 'bir', ['uz-UZ' => 'Саҳифа']);
        $this->legacyPage(2, 'news', ['uz-UZ' => 'Янгиликлар']);
        $this->legacyPage(3, 'navoi', ['uz-UZ' => 'Навоий']);
        Branch::factory()->create(['slug' => 'navoi']);
        foreach ([7, 8] as $id) {
            $this->legacy('post', ['id' => $id, 'slug' => 'bir']);
        }
        $this->artisan('legacy:import')->assertSuccessful();
        $this->artisan('legacy:import')->assertSuccessful();

        $this->assertSame(['bir'], Page::pluck('slug')->all());
        $this->assertSame(['bir-2', 'bir-3'], Post::orderBy('legacy_id')->pluck('slug')->all());
    }

    public function test_categories_adopt_seeded_ones_and_cover_uses_original(): void
    {
        $this->image('c.jpg');
        $this->image('c-400x300.jpg');
        $this->legacy('post_category', ['id' => 1, 'slug' => 'root', 'depth' => 0]);
        $this->legacy('post_category', ['id' => 4, 'slug' => 'news']);
        $this->legacy('post', ['id' => 1, 'slug' => 'p', 'category_id' => 4, 'thumbnail' => '/uploads/2019/05/c-400x300.jpg']);
        $this->artisan('legacy:import')->assertSuccessful();

        $post = Post::first();
        $this->assertSame('news', $post->category->slug);
        $this->assertSame(1, Category::where('slug', 'news')->count());
        $this->assertSame('/uploads/2019/05/c.jpg', $post->getFirstMedia('cover')->getCustomProperty('legacy_url'));
        $this->assertSame('2019-05-19 10:32:13', $post->created_at->format('Y-m-d H:i:s'));
    }

    public function test_menu_tree_and_links(): void
    {
        $rows = [
            ['id' => 'markaz', 'link' => '#'],
            ['id' => 'lab', 'link' => '/site/lab', 'parent_id' => 'markaz'],
            ['id' => 'chuqur', 'link' => 'http://agroxizmat.uz/uz-UZ/plan', 'parent_id' => 'lab'],
            ['id' => 'yetim', 'link' => '/x', 'parent_id' => 'yoq'],
            ['id' => 'yomon', 'link' => 'javascript:alert(1)'],
            ['id' => 'egov', 'link' => 'e-gov', 'alwaysVisible' => 0],
            ['id' => 'admin', 'link' => '/user', 'menu_id' => 'admin-menu'],
        ];
        foreach ($rows as $row) {
            $this->legacy('menu_link', $row);
        }
        $this->artisan('legacy:import')->assertSuccessful();

        $items = MenuItem::whereNotNull('legacy_id')->get()->keyBy('legacy_id');
        $this->assertEqualsCanonicalizing(['markaz', 'lab', 'chuqur', 'yomon', 'egov'], $items->keys()->all());
        $this->assertSame(['/lab', '/plan', '/e-gov'], [$items['lab']->url, $items['chuqur']->url, $items['egov']->url]);
        $this->assertSame($items['markaz']->id, $items['lab']->parent_id);
        $this->assertSame($items['markaz']->id, $items['chuqur']->parent_id);
        $this->assertFalse($items['egov']->is_visible);
        $this->assertStringNotContainsString('javascript:', $items['yomon']->url);
    }
}
