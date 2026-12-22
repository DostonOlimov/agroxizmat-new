<?php

namespace Tests\Feature;

use App\Enums\MenuLocation;
use App\Filament\Resources\Documents\Pages\CreateDocument;
use App\Models\Document;
use App\Models\DocumentSection;
use App\Models\MenuItem;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DocumentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Tests\TestCase;

class DocumentTest extends TestCase
{
    use RefreshDatabase;

    private const PDF = "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF";

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('public');
    }

    private function form(array $data): Testable
    {
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::factory()->create()->assignRole('editor')->fresh());

        return Livewire::test(CreateDocument::class)
            ->fillForm(['title' => 'Hujjat', 'document_section_id' => DocumentSection::factory()->create()->id, ...$data])
            ->call('create');
    }

    public function test_seeder_fills_sections_files_and_menu_once(): void
    {
        $root = storage_path('framework/testing/docs-'.Str::random(8));
        File::ensureDirectoryExists("{$root}/2025/03");
        File::put("{$root}/2025/03/1-dmning-nizomi.pdf", self::PDF);
        config(['legacy.uploads_path' => $root]);
        $menu = MenuItem::create(['location' => MenuLocation::Main, 'label' => ['uz-UZ' => 'Қонунлар'], 'url' => '#']);
        $menu->forceFill(['legacy_id' => 'zakony'])->save();

        try {
            $this->seed(DocumentSeeder::class);
            $count = Document::count();
            $this->seed(DocumentSeeder::class);
        } finally {
            File::deleteDirectory($root);
        }

        $this->assertSame([$count, '/konunlar'], [Document::count(), $menu->fresh()->url]);
        $this->get('/ru-RU/polozenie-centra')->assertOk()->assertSee('1-dmning-nizomi.pdf')->assertSee('PDF, ');
        // Fayli topilmagan hujjat havolasiz chiqib qolmaydi.
        $this->get('/uz-UZ/reports')->assertOk()->assertDontSee('Бухгалтерия баланси');

        foreach (array_keys(config('locales.supported')) as $locale) {
            $this->get("/$locale/documents")->assertOk()->assertSee("/$locale/tenders")->assertDontSee('site.');
            foreach (DocumentSection::pluck('slug') as $slug) {
                $this->get("/$locale/$slug")->assertOk()->assertDontSee('site.');
            }
        }
        $this->get('/oz-OZ/hukumat-karor')->assertSee('https://lex.uz/docs/-4416955');
        $this->get('/ru-RU/hukumat-karor')->assertSee('https://lex.uz/docs/4423331');
        $this->get('/uz-UZ/vacancy')->assertDontSee('ҳайдовчиси');
    }

    public function test_expired_documents_move_to_archive_after_the_last_day(): void
    {
        $section = DocumentSection::factory()->create(['slug' => 'tenders']);
        Document::factory()->for($section, 'section')->create(['closes_on' => today()]);
        $this->get('/uz-UZ/tenders')->assertDontSee('Архив');

        $this->travel(1)->days();
        $this->get('/uz-UZ/tenders')->assertSee('Архив');
    }

    public function test_hidden_section_and_draft_are_not_shown(): void
    {
        $hidden = DocumentSection::factory()->create(['is_visible' => false]);
        $draft = Document::factory()->create(['is_published' => false, 'title' => ['uz-UZ' => 'Қоралама']]);

        $this->get("/uz-UZ/{$hidden->slug}")->assertNotFound();
        $this->get('/uz-UZ/documents')->assertDontSee($hidden->slug);
        $this->get("/uz-UZ/{$draft->section->slug}")->assertOk()->assertDontSee('Қоралама');
    }

    public function test_old_urls_redirect(): void
    {
        foreach (['nd' => 'documents', 'davxarid' => 'xaridlar', 'konstituciya' => 'konunlar'] as $old => $new) {
            $this->get("/ru-RU/$old")->assertStatus(301)->assertRedirect("/ru-RU/$new");
        }
    }

    public function test_editor_uploads_document(): void
    {
        $this->form(['file' => [UploadedFile::fake()->createWithContent('nizom.pdf', self::PDF)]])->assertHasNoFormErrors();

        $document = Document::sole();
        $this->assertSame('pdf', $document->getFirstMedia('file')->extension);
        $this->get("/uz-UZ/{$document->section->slug}")->assertSee($document->href(), false);
    }

    public function test_dangerous_file_is_rejected(): void
    {
        // Ichi PDF ga o'xshaydi, lekin brauzer uni HTML sifatida ochadi.
        $this->form(['file' => [UploadedFile::fake()->createWithContent('a.html', self::PDF.'<script>x()</script>')]])
            ->assertHasFormErrors(['file']);
        $this->assertSame(0, Document::count());
    }

    public function test_script_url_is_rejected(): void
    {
        $this->form(['url' => 'javascript:alert(1)'])->assertHasFormErrors(['url']);
    }

    public function test_empty_document_is_rejected(): void
    {
        $this->form([])->assertHasFormErrors(['description']);
    }
}
