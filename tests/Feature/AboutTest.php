<?php

namespace Tests\Feature;

use App\Enums\MenuLocation;
use App\Filament\Resources\Employees\Pages\CreateEmployee;
use App\Models\Branch;
use App\Models\DocumentSection;
use App\Models\Employee;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\User;
use Database\Seeders\AboutSeeder;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DocumentSeeder;
use Database\Seeders\StaffSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AboutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('public');
        config(['legacy.uploads_path' => storage_path('framework/testing/yoq')]);
    }

    private function menu(string $legacyId, string $url, MenuLocation $location = MenuLocation::Main): MenuItem
    {
        $item = MenuItem::create(['location' => $location, 'label' => ['uz-UZ' => $legacyId], 'url' => $url]);
        $item->forceFill(['legacy_id' => $legacyId])->save();

        return $item;
    }

    public function test_seeder_fills_pages_staff_and_menu_once(): void
    {
        Page::factory()->create(['slug' => 'e-gov', 'content' => ['uz-UZ' => '<p>Pellentesque ut urna</p>']]);
        $lab = Page::factory()->create(['slug' => 'lab', 'content' => ['uz-UZ' => '<p>Pellentesque ut urna</p>']]);
        $financing = Page::factory()->create(['slug' => 'financing', 'content' => ['uz-UZ' => '<p>Tahrirlangan</p>']]);
        $about = $this->menu('o-centre', '#');
        $structure = $this->menu('organizacionnaa-struktura', '#');
        $edited = $this->menu('o-nas', '/news', MenuLocation::Top);
        $dead = $this->menu('facebook', '#facebook', MenuLocation::Social);

        $this->seed([StaffSeeder::class, DocumentSeeder::class, AboutSeeder::class]);
        $counts = [Page::count(), Employee::count(), DocumentSection::count(), MenuItem::count()];
        $this->seed(AboutSeeder::class);
        $this->assertSame($counts, [Page::count(), Employee::count(), DocumentSection::count(), MenuItem::count()]);

        $this->assertSame(14, Employee::where('is_leader', false)->count());
        $this->assertFalse($lab->fresh()->is_published);
        $this->assertStringContainsString('Tahrirlangan', $financing->fresh()->getTranslation('content', 'uz-UZ'));
        $this->assertSame('/taskilij-tuzulma', $structure->fresh()->url);
        $this->assertSame('/news', $edited->fresh()->url);
        $this->assertFalse($dead->fresh()->is_visible);
        $this->assertSame(['/maininfo', '/centeroffice', '/financing', '/vacancy'], $about->children()->pluck('url')->all());

        foreach (['uz-UZ', 'oz-OZ', 'ru-RU', 'en'] as $locale) {
            foreach (['maininfo', 'asosij-vazifa-va-funksialar', 'taskilij-tuzulma', 'financing', 'e-gov', 'centeroffice', 'rukovodstvo', 'map', 'yer', 'filiallar-tuzilmasi', 'reestr_uslug'] as $slug) {
                $this->get("/{$locale}/{$slug}")->assertOk()->assertDontSee('Pellentesque');
            }
        }

        // Hujjati yo'q bo'limda "ma'lumot yo'q" yozuvi izoh bilan takrorlanmaydi.
        $this->get('/uz-UZ/byudjet')->assertOk()->assertSee('Марказ бюджет ташкилоти ҳисобланмайди.')->assertDontSee('Ҳозирча маълумот йўқ.');
    }

    public function test_leaders_departments_and_branch_staff_are_separate(): void
    {
        Employee::factory()->create(['name' => ['uz-UZ' => 'Директор Исми']]);
        Employee::factory()->create(['name' => ['uz-UZ' => 'Бўлим Бошлиғи'], 'is_leader' => false]);
        Employee::factory()->for(Branch::factory())->create(['name' => ['uz-UZ' => 'Филиал Бошлиғи'], 'is_leader' => false]);

        $this->get('/uz-UZ/rukovodstvo')->assertOk()->assertSee('Директор Исми')->assertDontSee('Бўлим Бошлиғи');
        $this->get('/uz-UZ/centeroffice')->assertOk()->assertSee('Бўлим Бошлиғи')->assertDontSee('Директор Исми')->assertDontSee('Филиал Бошлиғи');
    }

    public function test_map_lists_menu_and_hides_invisible_items(): void
    {
        $parent = MenuItem::create(['location' => MenuLocation::Main, 'label' => ['uz-UZ' => 'Марказ'], 'url' => '#']);
        MenuItem::create(['location' => MenuLocation::Main, 'parent_id' => $parent->id, 'label' => ['uz-UZ' => 'Кўринади'], 'url' => '/financing']);
        MenuItem::create(['location' => MenuLocation::Main, 'parent_id' => $parent->id, 'label' => ['uz-UZ' => 'Яширин банд'], 'url' => '/x', 'is_visible' => false]);
        DocumentSection::factory()->create(['title' => ['uz-UZ' => 'Ошкора бўлим']]);
        DocumentSection::factory()->create(['title' => ['uz-UZ' => 'Ёпиқ бўлим'], 'is_visible' => false]);

        $this->get('/uz-UZ/map')->assertOk()->assertSee('/uz-UZ/financing', false)->assertSee('Ошкора бўлим')
            ->assertDontSee('Яширин банд')->assertDontSee('Ёпиқ бўлим');
    }

    public function test_old_addresses_redirect(): void
    {
        $this->get('/uz-UZ/aboutegov')->assertStatus(301)->assertRedirect('/uz-UZ/e-gov');
        $this->get('/uz-UZ/openreestr')->assertStatus(301)->assertRedirect('/uz-UZ/reestr_uslug');
        $this->get('/ru-RU/about2')->assertStatus(301)->assertRedirect('/ru-RU/maininfo');
    }

    public function test_editor_adds_department_head(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::factory()->create()->assignRole('editor')->fresh());
        Livewire::test(CreateEmployee::class)
            ->fillForm(['name' => 'Янги ходим', 'position' => 'Бўлим бошлиғи', 'is_leader' => false])
            ->call('create')->assertHasNoFormErrors();

        $this->assertFalse(Employee::sole()->is_leader);
    }
}
