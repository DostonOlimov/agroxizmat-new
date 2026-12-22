<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ProductionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_sitemap_lists_published_content_in_all_locales(): void
    {
        Post::factory()->create(['slug' => 'ochiq']);
        Post::factory()->create(['slug' => 'qoralama', 'is_published' => false]);

        $xml = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml')
            ->assertSee('/ru-RU/ochiq', false)->assertSee('hreflang="uz-Latn"', false)->assertDontSee('qoralama', false)->getContent();
        $this->assertNotFalse(simplexml_load_string($xml));
    }

    public function test_robots_blocks_everything_outside_production(): void
    {
        $this->get('/robots.txt')->assertOk()->assertSee("Disallow: /\n", false);
        $this->get('/uz-UZ')->assertHeader('X-Robots-Tag');

        $this->app['env'] = 'production';
        $this->get('/robots.txt')->assertSee('Sitemap: ', false)->assertSee('Disallow: /admin', false);
        $this->get('https://localhost/uz-UZ')->assertHeaderMissing('X-Robots-Tag')->assertHeader('Strict-Transport-Security');
    }

    public function test_security_headers_and_script_nonce(): void
    {
        $response = $this->get('/uz-UZ')->assertHeader('X-Content-Type-Options', 'nosniff')->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        preg_match("/'nonce-([^']+)'/", $response->headers->get('Content-Security-Policy'), $match);
        $response->assertSee('<script nonce="'.$match[1].'">', false);

        $this->get('/admin/login')->assertOk()->assertHeader('X-Frame-Options', 'SAMEORIGIN')->assertHeaderMissing('Content-Security-Policy');
    }

    public function test_meta_tags_come_from_content(): void
    {
        Post::factory()->create(['slug' => 'yangi', 'title' => ['uz-UZ' => 'Сарлавҳа'], 'content' => ['uz-UZ' => '<p>Биринчи "гап".</p><p>Иккинчи &amp; гап.</p>']]);

        $this->get('/uz-UZ/yangi')->assertOk()
            ->assertSee('<meta name="description" content="Биринчи &quot;гап&quot;. Иккинчи &amp; гап.">', false)
            ->assertSee('<meta property="og:type" content="article">', false)
            ->assertSee('rel="canonical" href="'.url('uz-UZ/yangi').'"', false);
        $this->get('/uz-UZ/news?page=2&x=1')->assertSee('/uz-UZ/news?page=2"', false);
    }

    public function test_error_pages_follow_language(): void
    {
        config(['app.debug' => false]);

        $this->get('/ru-RU/yoq')->assertNotFound()->assertSee('Страница не найдена');
        $this->get('/butunlay/yoq/manzil')->assertNotFound()->assertSee('Саҳифа топилмади');
    }

    public function test_error_views_render_without_database(): void
    {
        foreach ([403, 404, 419, 429, 500, 503] as $code) {
            $this->assertStringContainsString((string) $code, view("errors.{$code}")->render());
        }
        $this->assertSame([], array_filter([403, 404, 419, 429, 500, 503], fn (int $code): bool => __("site.errors.{$code}") === "site.errors.{$code}"));
    }

    public function test_client_ip_cannot_be_forged_from_untrusted_address(): void
    {
        Route::get('/ip-sinovi', fn () => request()->ip());

        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.5'])->get('/ip-sinovi', ['X-Forwarded-For' => '1.2.3.4'])->assertSee('203.0.113.5');
        $this->withServerVariables(['REMOTE_ADDR' => '127.0.0.1'])->get('/ip-sinovi', ['X-Forwarded-For' => '1.2.3.4'])->assertSee('1.2.3.4');
    }
}
