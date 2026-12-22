<?php

namespace Tests\Feature;

use App\Enums\DocumentGroup;
use App\Enums\MenuLocation;
use App\Filament\Resources\Albums\Pages\CreateAlbum;
use App\Filament\Resources\ServicePrices\Pages\CreateServicePrice;
use App\Filament\Resources\Services\Pages\CreateService;
use App\Filament\Resources\Videos\Pages\CreateVideo;
use App\Models\Album;
use App\Models\Document;
use App\Models\DocumentSection;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Service;
use App\Models\ServicePrice;
use App\Models\User;
use App\Models\Video;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DocumentSeeder;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('public');
    }

    private function signIn(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::factory()->create()->assignRole('editor')->fresh());
    }

    private function menu(string $legacyId, string $url = '#'): MenuItem
    {
        $item = MenuItem::create(['location' => MenuLocation::Main, 'label' => ['uz-UZ' => $legacyId], 'url' => $url]);
        $item->forceFill(['legacy_id' => $legacyId])->save();

        return $item;
    }

    public function test_seeder_fills_everything_once(): void
    {
        $root = storage_path('framework/testing/services-'.Str::random(8));
        File::ensureDirectoryExists("{$root}/2020/09");
        File::ensureDirectoryExists("{$root}/2019/08");
        File::put("{$root}/2020/09/1.jpg", UploadedFile::fake()->image('a.jpg', 60, 40)->getContent());
        File::put("{$root}/2019/08/photo2019-07-2914-25-35.jpg", UploadedFile::fake()->image('b.jpg', 60, 40)->getContent());
        config(['legacy.uploads_path' => $root]);
        $parent = $this->menu('uslugi-centra');
        $grain = $this->menu('uslugi-po-sertifikacii-zerna-zernobobovyh');
        $edited = $this->menu('fotogalerea', '/news');

        try {
            $this->seed([DocumentSeeder::class, ServiceSeeder::class]);
            $counts = [Service::count(), ServicePrice::count(), Page::count(), Album::count(), Video::count(), MenuItem::count(), Document::count()];
            $this->seed(ServiceSeeder::class);
        } finally {
            File::deleteDirectory($root);
        }

        $this->assertSame([3, 67, 7, 5, 14], array_slice($counts, 0, 5));
        $this->assertSame($counts, [Service::count(), ServicePrice::count(), Page::count(), Album::count(), Video::count(), MenuItem::count(), Document::count()]);
        $this->assertSame(1, Album::first()->getMedia('photos')->count());
        $this->assertStringStartsWith('/uslugi-po-sertifikacii-zerna', $grain->fresh()->url);
        $this->assertSame('Дон ва дон маҳсулотларини сертификатлаштириш', $grain->fresh()->getTranslation('label', 'uz-UZ'));
        $this->assertSame('/news', $edited->fresh()->url);
        $this->assertSame('/service', $parent->children()->first()->url);

        // Fayli topilmagan hujjat saytda ko'rinmaydi, rasm esa yangi manzilga o'tadi.
        $this->assertFalse(Document::where('title->uz-UZ', 'Сертификатлаштириш шартномаси')->sole()->is_published);
        $this->get('/uz-UZ/pahta-va-pahta-tolasini-sertifikatlas-hizmatlari')->assertOk()
            ->assertSee('/storage/uploads/2020/09/1.jpg', false)->assertSee("8\u{A0}408\u{A0}463\u{A0}сўм")->assertSee("1\u{A0}600\u{A0}АҚШ доллари");

        foreach (['uz-UZ', 'oz-OZ', 'ru-RU', 'en'] as $locale) {
            $this->get("/{$locale}/service")->assertOk()->assertSee("/{$locale}/davlat-xizmatlari", false)->assertSee('/blanka', false);
            foreach (Service::pluck('slug')->concat(Page::pluck('slug')) as $slug) {
                $this->get("/{$locale}/{$slug}")->assertOk();
            }
        }
    }

    public function test_service_page_shows_prices_groups_and_open_documents(): void
    {
        $section = DocumentSection::factory()->create(['group' => DocumentGroup::Services]);
        $norms = DocumentSection::factory()->create(['title' => ['uz-UZ' => 'Стандартлар']]);
        $service = Service::factory()->create([
            'document_section_id' => $section->id, 'norms_section_id' => $norms->id,
            'content' => ['uz-UZ' => '<p>Матн</p><script>alert(1)</script>'], 'price_note' => ['uz-UZ' => 'Нарх изоҳи'],
        ]);
        ServicePrice::factory()->for($service)->count(2)->create(['heading' => ['uz-UZ' => 'Синовлар'], 'amount' => 553813.5]);
        Document::factory()->for($section, 'section')->create(['title' => ['uz-UZ' => 'Амалдаги'], 'closes_on' => now()->addDay()]);
        Document::factory()->for($section, 'section')->create(['title' => ['uz-UZ' => 'Муддати ўтган'], 'closes_on' => now()->subDay()]);

        $response = $this->get("/uz-UZ/{$service->slug}")->assertOk()
            ->assertSee("553\u{A0}813,50\u{A0}сўм")->assertSee('Нарх изоҳи')->assertSee('Амалдаги')->assertSee('Стандартлар')
            ->assertDontSee('Муддати ўтган')->assertDontSee('alert(1)', false);
        $this->assertSame(1, substr_count($response->getContent(), 'Синовлар'));

        $service->update(['is_visible' => false]);
        $this->get("/uz-UZ/{$service->slug}")->assertNotFound();
        $this->get('/uz-UZ/service')->assertOk()->assertDontSee($service->title);
    }

    public function test_gallery_hides_empty_and_hidden_albums(): void
    {
        $album = Album::factory()->create(['title' => ['uz-UZ' => 'Лаборатория']]);
        $album->addMedia(UploadedFile::fake()->image('a.jpg', 900, 600))->toMediaCollection('photos');
        Album::factory()->create(['title' => ['uz-UZ' => 'Бўш альбом']]);
        Video::factory()->create(['title' => ['uz-UZ' => 'Филиал ҳақида']]);

        $this->get('/uz-UZ/album')->assertOk()->assertSee('Лаборатория')->assertSee('-thumb.webp', false)->assertDontSee('Бўш альбом');
        $this->get("/uz-UZ/album/{$album->id}")->assertOk()->assertSee('-thumb.webp', false);
        $this->get('/uz-UZ/video')->assertOk()->assertSee('Филиал ҳақида')->assertSee('https://youtu.be/', false);

        $album->update(['is_visible' => false]);
        $this->get("/uz-UZ/album/{$album->id}")->assertNotFound();
    }

    public function test_old_registry_address_redirects(): void
    {
        $this->get('/uz-UZ/uslugi%20reestr')->assertRedirect('/uz-UZ/davlat-xizmatlari')->assertStatus(301);
    }

    public function test_editor_creates_service_price_and_album(): void
    {
        $this->signIn();
        Livewire::test(CreateService::class)
            ->fillForm(['title' => 'Хизмат', 'slug' => 'xizmat', 'document_section_id' => DocumentSection::factory()->create()->id])
            ->call('create')->assertHasNoFormErrors();
        $service = Service::sole();

        Livewire::test(CreateServicePrice::class)
            ->fillForm(['service_id' => $service->id, 'name' => 'Синов', 'amount' => '14203.50', 'currency' => 'UZS'])
            ->call('create')->assertHasNoFormErrors();
        $this->assertSame('14203.50', $service->prices()->sole()->amount);

        Livewire::test(CreateServicePrice::class)
            ->fillForm(['service_id' => $service->id, 'name' => 'Синов', 'amount' => '-1', 'currency' => 'UZS'])
            ->call('create')->assertHasFormErrors(['amount']);

        Livewire::test(CreateAlbum::class)
            ->fillForm(['title' => 'Альбом', 'photos' => [UploadedFile::fake()->image('a.jpg', 600, 400), UploadedFile::fake()->image('b.png', 600, 400)]])
            ->call('create')->assertHasNoFormErrors();
        $this->assertSame(2, Album::sole()->getMedia('photos')->count());
    }

    #[DataProvider('slugs')]
    public function test_reserved_slugs_are_rejected(string $slug): void
    {
        $this->signIn();
        Livewire::test(CreateService::class)->fillForm(['title' => 'Хизмат', 'slug' => $slug])->call('create')->assertHasFormErrors(['slug']);
    }

    public static function slugs(): array
    {
        return [['service'], ['album'], ['video']];
    }

    public function test_video_accepts_only_youtube_links(): void
    {
        $this->signIn();
        foreach (['https://example.com/watch?v=GDs4qvf8RuI', 'javascript:alert(1)', 'https://youtu.be/qisqa'] as $url) {
            Livewire::test(CreateVideo::class)->fillForm(['title' => 'Видео', 'url' => $url])->call('create')->assertHasFormErrors(['url']);
        }
        Livewire::test(CreateVideo::class)->fillForm(['title' => 'Видео', 'url' => 'https://www.youtube.com/watch?v=-RPjX0l-GvE&t=32s'])->call('create')->assertHasNoFormErrors();
    }
}
