<?php

namespace Tests\Feature;

use App\Enums\MenuLocation;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public static function locales(): array
    {
        return [['uz-UZ', 'Янгиликлар'], ['oz-OZ', 'Yangiliklar'], ['ru-RU', 'Новости'], ['en', 'News']];
    }

    #[DataProvider('locales')]
    public function test_every_locale_renders(string $locale, string $news): void
    {
        $this->get("/$locale")->assertOk();
        $this->get("/$locale/news")->assertOk()->assertSee($news);
    }

    public function test_root_redirects_and_unknown_locale_is_404(): void
    {
        $this->get('/')->assertRedirect('/uz-UZ');
        $this->get('/de/news')->assertNotFound();
    }

    public function test_translation_is_shown_and_missing_one_falls_back(): void
    {
        Page::factory()->create(['slug' => 'kengash', 'title' => ['uz-UZ' => 'Кенгаш', 'ru-RU' => 'Совет']]);

        $this->get('/ru-RU/kengash')->assertOk()->assertSee('Совет');
        $this->get('/en/kengash')->assertOk()->assertSee('Кенгаш');
    }

    public function test_legacy_urls_keep_working(): void
    {
        Page::factory()->create(['slug' => 'eski sahifa']);
        Page::factory()->create(['slug' => 'Center']);

        $this->get('/uz-UZ/eski%20sahifa')->assertOk();
        $this->get('/uz-UZ/Center')->assertOk();
        $this->get('/uz-UZ/site/Center')->assertStatus(301)->assertRedirect('/uz-UZ/Center');
    }

    public function test_drafts_and_scheduled_posts_are_hidden(): void
    {
        $draft = Post::factory()->create(['is_published' => false, 'title' => ['uz-UZ' => 'Қоралама']]);
        $future = Post::factory()->create(['published_at' => now()->addDay(), 'title' => ['uz-UZ' => 'Келажак']]);

        $this->get('/uz-UZ/news')->assertDontSee('Қоралама')->assertDontSee('Келажак');
        $this->get("/uz-UZ/{$draft->slug}")->assertNotFound();
        $this->get("/uz-UZ/{$future->slug}")->assertNotFound();
    }

    public function test_category_lists_only_its_posts(): void
    {
        $category = Category::create(['slug' => 'document', 'name' => ['uz-UZ' => 'Ҳужжатлар']]);
        Post::factory()->create(['category_id' => $category->id, 'title' => ['uz-UZ' => 'Ичида']]);
        Post::factory()->create(['title' => ['uz-UZ' => 'Ташқарида']]);

        $this->get('/uz-UZ/category/document')->assertOk()->assertSee('Ичида')->assertDontSee('Ташқарида');
    }

    public function test_content_html_is_sanitized(): void
    {
        Page::factory()->create(['slug' => 'xss', 'content' => ['uz-UZ' => '<p>Матн</p><script>alert(1)</script><img src="/a.png" onerror="alert(2)"><a href="javascript:alert(3)">x</a>']]);

        $this->get('/uz-UZ/xss')->assertOk()->assertSee('Матн')
            ->assertDontSee('alert(', false)->assertDontSee('onerror', false);
    }

    public function test_menu_links_get_locale_prefix_and_hidden_items_are_skipped(): void
    {
        $parent = MenuItem::create(['location' => MenuLocation::Main, 'label' => ['uz-UZ' => 'Марказ'], 'url' => '#']);
        MenuItem::create(['location' => MenuLocation::Main, 'parent_id' => $parent->id, 'label' => ['uz-UZ' => 'Раҳбарият'], 'url' => '/rukovodstvo']);
        MenuItem::create(['location' => MenuLocation::Main, 'label' => ['uz-UZ' => 'Яширин'], 'url' => '/x', 'is_visible' => false]);

        $this->get('/ru-RU')->assertSee('/ru-RU/rukovodstvo')->assertSee('Раҳбарият')->assertDontSee('Яширин');
    }

    public function test_post_page_lists_other_published_posts(): void
    {
        $post = Post::factory()->create(['title' => ['uz-UZ' => 'Очилган янгилик']]);
        $other = Post::factory()->create(['title' => ['uz-UZ' => 'Бошқа янгилик']]);
        Post::factory()->create(['title' => ['uz-UZ' => 'Қоралама янгилик'], 'is_published' => false]);

        $this->get("/uz-UZ/{$post->slug}")->assertOk()->assertSee('Бошқа янгилик')->assertDontSee('Қоралама янгилик')
            ->assertViewHas('latest', fn ($latest): bool => $latest->modelKeys() === [$other->id]);
    }
}
