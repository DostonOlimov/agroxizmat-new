<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\NewsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NewsSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_news_are_imported_once_with_dates_and_fake_ones_are_hidden(): void
    {
        $this->withoutVite();
        Storage::fake('public');
        config(['legacy.uploads_path' => storage_path('framework/testing/yoq')]);
        $fake = Post::factory()->create(['title' => ['uz-UZ' => 'voluptatem quia reiciendis voluptatibus']]);
        $own = Post::factory()->create(['title' => ['uz-UZ' => 'Ўз янгилигимиз'], 'published_at' => '2018-01-01']);

        $category = Category::create(['slug' => 'open-information', 'name' => ['uz-UZ' => 'Очиқ'], 'description' => ['en' => 'Pellentesque ut urna']]);

        $this->seed([DatabaseSeeder::class, NewsSeeder::class]);
        $count = Post::count();
        Post::firstWhere('slug', 'hashar---elga-yarashar')->update(['title' => ['uz-UZ' => 'Таҳрирланган']]);
        $this->seed(NewsSeeder::class);

        $this->assertSame($count, Post::count());
        $this->assertGreaterThan(200, $count);
        $this->assertFalse($fake->fresh()->is_published);
        $this->assertTrue($own->fresh()->is_published);

        $this->assertSame([], $category->fresh()->getTranslations('description'));

        $post = Post::firstWhere('slug', 'hashar---elga-yarashar');
        $this->assertSame('Таҳрирланган', $post->title);
        $this->assertSame('2025-03-15', $post->published_at->toDateString());

        // Mahalliy uploads'da yo'q rasm qo'shimcha papkadan olinadi.
        $latest = Post::published()->latest('published_at')->first();
        $this->assertSame('Direktor-va-yoshlar-uchrashuvi', $latest->slug);
        $this->assertNotNull($latest->getFirstMedia('cover'));
        $this->assertStringContainsString('/storage/uploads/2026/06/photo1.jpg', $latest->getTranslation('content', 'uz-UZ'));
        $this->get('/oz-OZ/hashar---elga-yarashar')->assertOk();
    }
}
