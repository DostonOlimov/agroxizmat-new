<?php

namespace Tests\Feature;

use App\Filament\Resources\MenuItems\Pages\CreateMenuItem;
use App\Filament\Resources\Pages\Pages\CreatePage;
use App\Filament\Resources\Posts\Pages\CreatePost;
use App\Filament\Resources\Posts\Pages\EditPost;
use App\Models\Album;
use App\Models\Branch;
use App\Models\Document;
use App\Models\Employee;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Post;
use App\Models\ServicePrice;
use App\Models\Slide;
use App\Models\User;
use App\Models\Video;
use Database\Seeders\DatabaseSeeder;
use Filament\Auth\Pages\Login;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        Storage::fake('public');
    }

    private function signIn(string $role = 'editor'): User
    {
        $user = User::factory()->create()->assignRole($role)->fresh();
        $this->actingAs($user);

        return $user;
    }

    public function test_guest_and_user_without_role_cannot_enter(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
    }

    public function test_user_with_authenticator_secret_signs_in_with_password_only(): void
    {
        $user = User::factory()->create()->assignRole('admin');
        $user->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

        Livewire::test(Login::class)
            ->fillForm(['email' => $user->email, 'password' => 'password'])
            ->call('authenticate')->assertHasNoFormErrors()->assertRedirect('/admin');

        $this->assertAuthenticatedAs($user);
    }

    #[DataProvider('screens')]
    public function test_screens_open(string $path): void
    {
        $this->signIn();
        Post::factory()->create();
        Document::factory()->create();
        ServicePrice::factory()->create();
        Album::factory()->create();
        Slide::factory()->create();
        Video::factory()->create();
        Employee::factory()->for(Branch::factory())->create();
        $this->get("/admin$path")->assertOk();
    }

    public static function screens(): array
    {
        return array_map(fn (string $path) => [$path], [
            '', '/profile', '/posts', '/posts/create', '/posts/1/edit', '/pages', '/pages/create',
            '/categories', '/categories/create', '/categories/1/edit', '/menu-items', '/menu-items/create', '/menu-items/1/edit',
            '/branches', '/branches/create', '/branches/1/edit', '/employees', '/employees/create', '/employees/1/edit',
            '/documents', '/documents/create', '/documents/1/edit', '/document-sections', '/document-sections/create', '/document-sections/1/edit',
            '/services', '/services/create', '/services/1/edit', '/service-prices', '/service-prices/create', '/service-prices/1/edit',
            '/albums', '/albums/create', '/albums/1/edit', '/videos', '/videos/create', '/videos/1/edit',
            '/slides', '/slides/create', '/slides/1/edit',
        ]);
    }

    public function test_post_is_saved_with_cover_and_audit_log(): void
    {
        $user = $this->signIn();

        Livewire::test(CreatePost::class)
            ->fillForm([
                'title' => 'Янги лаборатория', 'slug' => 'yangi-laboratoriya', 'content' => '<p>Матн</p>',
                'is_published' => true, 'published_at' => now(), 'cover' => [UploadedFile::fake()->image('a.jpg', 800, 600)],
            ])
            ->call('create')->assertHasNoFormErrors();

        $post = Post::firstWhere('slug', 'yangi-laboratoriya');
        $this->assertSame('Янги лаборатория', $post->getTranslation('title', 'uz-UZ'));
        $this->assertTrue($post->getFirstMedia('cover')->hasGeneratedConversion('card'));
        $this->assertDatabaseHas('activity_log', ['subject_type' => Post::class, 'subject_id' => $post->id, 'causer_id' => $user->id]);
    }

    public function test_translations_are_edited_independently(): void
    {
        $this->signIn();
        $post = Post::factory()->create(['title' => ['uz-UZ' => 'Асл']]);

        Livewire::test(EditPost::class, ['record' => $post->id])
            ->set('activeLocale', 'ru-RU')
            ->fillForm(['title' => 'Оригинал'])
            ->call('save')->assertHasNoFormErrors();

        $this->assertSame(['uz-UZ' => 'Асл', 'ru-RU' => 'Оригинал'], $post->fresh()->getTranslations('title'));
    }

    public function test_php_file_cannot_be_uploaded_as_cover(): void
    {
        $this->signIn();

        Livewire::test(CreatePost::class)
            ->fillForm([
                'title' => 'Shell', 'slug' => 'shell', 'published_at' => now(),
                'cover' => [UploadedFile::fake()->createWithContent('shell.php', '<?php echo 1;')],
            ])
            ->call('create')->assertHasFormErrors(['cover']);

        $this->assertDatabaseMissing('posts', ['slug' => 'shell']);
        $this->assertDatabaseCount('media', 0);
    }

    public function test_slug_must_be_unique_across_pages_and_posts(): void
    {
        $this->signIn();
        Post::factory()->create(['slug' => 'band']);

        foreach (['band', 'news', '../x'] as $slug) {
            Livewire::test(CreatePage::class)
                ->fillForm(['title' => 'X', 'slug' => $slug, 'published_at' => now()])
                ->call('create')->assertHasFormErrors(['slug']);
        }

        $this->assertSame(0, Page::count());
    }

    public function test_menu_rejects_script_urls(): void
    {
        $this->signIn();
        $before = MenuItem::count();

        foreach (['javascript:alert(1)', '//evil.example'] as $url) {
            Livewire::test(CreateMenuItem::class)
                ->fillForm(['label' => 'X', 'url' => $url, 'location' => 'main'])
                ->call('create')->assertHasFormErrors(['url']);
        }

        $this->assertSame($before, MenuItem::count());
    }

    public function test_admin_create_command_rejects_weak_password(): void
    {
        $question = 'Parol (kamida 12 belgi, harf va raqam)';
        $this->artisan('admin:create', ['email' => 'a@example.uz'])->expectsQuestion($question, 'qisqa')->assertFailed();
        $this->artisan('admin:create', ['email' => 'a@example.uz'])->expectsQuestion($question, 'Uzun-parol-2026')->assertSuccessful();

        $this->assertTrue(User::firstWhere('email', 'a@example.uz')->hasRole('admin'));
    }
}
