<?php

namespace Tests\Feature;

use App\Enums\Region;
use App\Filament\Resources\Branches\Pages\CreateBranch;
use App\Models\Branch;
use App\Models\Employee;
use App\Models\Page;
use App\Models\User;
use App\Support\RegionMap;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\StaffSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class StructureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('public');
        config(['legacy.uploads_path' => '/mavjud-emas']);
    }

    public function test_every_region_has_a_shape_on_the_map(): void
    {
        $codes = array_column(RegionMap::regions(), 'code');

        foreach (Region::cases() as $region) {
            $this->assertContains($region->value, $codes);
        }
    }

    public function test_seeded_data_renders_in_all_locales_and_seeder_is_safe_to_rerun(): void
    {
        $this->seed(StaffSeeder::class);
        Branch::firstWhere('slug', 'navoi')->update(['phone' => '+998 79 000-00-00']);
        $this->seed(StaffSeeder::class);

        $this->assertSame([13, 16], [Branch::count(), Employee::count()]);
        $this->assertSame('+998 79 000-00-00', Branch::firstWhere('slug', 'navoi')->phone);

        foreach (array_keys(config('locales.supported')) as $locale) {
            $this->get("/$locale")->assertOk()->assertSee("/$locale/andijan");
            $this->get("/$locale/rukovodstvo")->assertOk()->assertSee('+998 71 244-87-50');
            $this->get("/$locale/hududif-filliallar")->assertOk()->assertSee('navoi@agroxizmat.uz');
            foreach (Branch::pluck('slug') as $slug) {
                $this->get("/$locale/$slug")->assertOk()->assertDontSee('site.');
            }
        }
        $this->get('/ru-RU/navoi')->assertSee('Навоийская область')->assertSee('Начальник филиала')->assertSee('mlat=40.09159', false);
        $this->get('/uz-UZ/tashkent')->assertDontSee('openstreetmap');
    }

    public function test_uploaded_building_photo_replaces_the_field_photo(): void
    {
        $branch = Branch::factory()->create(['sort' => 5]);
        $this->assertFileExists(public_path('images/branches/2.webp'));
        $this->get("/uz-UZ/{$branch->slug}")->assertOk()->assertSee('images/branches/2.webp');

        $branch->addMedia(UploadedFile::fake()->image('bino.jpg', 1200, 800))->toMediaCollection('building');
        $this->get("/uz-UZ/{$branch->slug}")->assertOk()->assertSee('bino-card.webp')->assertDontSee('images/branches');
    }

    public function test_hidden_branch_and_employee_are_not_shown(): void
    {
        $branch = Branch::factory()->create(['is_visible' => false, 'name' => ['uz-UZ' => 'Яширин филиал']]);
        Employee::factory()->create(['is_visible' => false, 'name' => ['uz-UZ' => 'Яширин раҳбар']]);
        Employee::factory()->for($branch)->create(['name' => ['uz-UZ' => 'Филиал раҳбари']]);

        $this->get('/uz-UZ/hududif-filliallar')->assertDontSee('Яширин филиал');
        $this->get("/uz-UZ/{$branch->slug}")->assertNotFound();
        $this->get('/uz-UZ/rukovodstvo')->assertDontSee('Яширин раҳбар')->assertDontSee('Филиал раҳбари');
    }

    public function test_biography_link_appears_only_when_page_is_published(): void
    {
        Employee::factory()->create(['page_slug' => 'karimov']);
        $this->get('/uz-UZ/rukovodstvo')->assertDontSee('/uz-UZ/karimov');

        $page = Page::factory()->create(['slug' => 'karimov', 'is_published' => false]);
        $this->get('/uz-UZ/rukovodstvo')->assertDontSee('/uz-UZ/karimov');

        $page->update(['is_published' => true]);
        $this->get('/uz-UZ/rukovodstvo')->assertSee('/uz-UZ/karimov');
    }

    public function test_admin_cannot_reuse_region_or_slug(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::factory()->create()->assignRole('editor')->fresh());
        Branch::factory()->create(['region' => Region::Navoi]);
        Page::factory()->create(['slug' => 'band']);

        Livewire::test(CreateBranch::class)
            ->fillForm(['name' => 'X', 'region' => Region::Navoi->value, 'slug' => 'band', 'latitude' => 10])
            ->call('create')->assertHasFormErrors(['region', 'slug', 'latitude', 'longitude']);
    }
}
