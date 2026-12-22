<?php

namespace Tests\Feature;

use App\Filament\Resources\Slides\Pages\CreateSlide;
use App\Filament\Widgets\PollStats;
use App\Http\Controllers\PollController;
use App\Models\Document;
use App\Models\DocumentSection;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\PollVote;
use App\Models\Post;
use App\Models\Service;
use App\Models\Slide;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\HomeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class HomeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('public');
    }

    public function test_seeder_fills_home_once(): void
    {
        $this->seed(HomeSeeder::class);
        $this->seed(HomeSeeder::class);

        $this->assertSame([4, 6, 1], [Slide::count(), MenuItem::count(), Page::count()]);
        $this->get('/uz-UZ')->assertOk()->assertSee('data-slide-step', false)->assertSee('https://my.gov.uz', false);
        $this->get('/en/president')->assertOk()->assertSee('Oliy Majlis');
    }

    public function test_home_shows_services_and_hides_invisible_slides(): void
    {
        Service::factory()->create(['title' => ['uz-UZ' => 'Дон хизмати']]);
        $slide = Slide::factory()->create(['title' => ['uz-UZ' => 'Яширин слайд'], 'is_visible' => false]);
        $slide->addMedia(UploadedFile::fake()->image('a.jpg', 1600, 640))->toMediaCollection('image');
        Slide::factory()->create(['title' => ['uz-UZ' => 'Расмсиз слайд']]);
        $shown = Slide::factory()->create(['title' => ['uz-UZ' => 'Кўринадиган'], 'url' => '/news']);
        $shown->addMedia(UploadedFile::fake()->image('b.jpg', 1600, 640))->toMediaCollection('image');

        $this->get('/uz-UZ')->assertOk()->assertSee('Дон хизмати')->assertSee('Кўринадиган')
            ->assertDontSee('Яширин слайд')->assertDontSee('Расмсиз слайд');
    }

    public function test_home_links_published_quick_pages_in_order(): void
    {
        DocumentSection::factory()->create(['slug' => 'blanka', 'title' => ['uz-UZ' => 'Ариза бланкалари']]);
        Page::factory()->create(['slug' => 'portal', 'title' => ['uz-UZ' => 'Портал орқали ариза']]);
        Page::factory()->create(['slug' => 'sertificates', 'title' => ['uz-UZ' => 'Ёпиқ саҳифа'], 'is_published' => false]);

        $this->get('/uz-UZ')->assertOk()->assertSeeInOrder(['Портал орқали ариза', 'Ариза бланкалари'])->assertDontSee('Ёпиқ саҳифа');
    }

    public function test_poll_counts_one_vote_per_browser(): void
    {
        $this->get('/uz-UZ')->assertSee('Овоз бериш');
        $this->post('/uz-UZ/poll', ['answer' => 'hack'])->assertSessionHasErrors('answer');
        $this->post('/uz-UZ/poll', ['answer' => 'good'])->assertRedirect('/uz-UZ#poll')->assertCookie(PollController::COOKIE);
        $this->withCookie(PollController::COOKIE, '1')->post('/uz-UZ/poll', ['answer' => 'best'])->assertRedirect();

        $this->assertSame(1, PollVote::count());
        $this->assertSame(['count' => 1, 'percent' => 100], PollVote::results()['good']);
        $this->withCookie(PollController::COOKIE, '1')->get('/uz-UZ')->assertSee('100%')->assertDontSee('Овоз бериш');
    }

    public function test_search_finds_published_content_only(): void
    {
        Post::factory()->create(['title' => ['uz-UZ' => 'Пахта ҳосили 100% тайёр']]);
        Post::factory()->create(['title' => ['uz-UZ' => 'Пахта қоралама'], 'is_published' => false]);
        Page::factory()->create(['title' => ['uz-UZ' => 'Саҳифа'], 'content' => ['uz-UZ' => '<p>Бу ерда Пахта ҳақида</p>']]);
        $section = DocumentSection::factory()->create(['is_visible' => false]);
        Document::factory()->for($section, 'section')->create(['title' => ['uz-UZ' => 'Пахта ёпиқ ҳужжат']]);

        $this->get('/uz-UZ/search?q='.urlencode('Пахта'))->assertOk()->assertSee('100% тайёр')->assertSee('Саҳифа')
            ->assertDontSee('Пахта қоралама')->assertDontSee('ёпиқ ҳужжат');
        $this->get('/uz-UZ/search?q='.urlencode('100% т'))->assertSee('100% тайёр');
        $this->get('/uz-UZ/search?q='.urlencode('1_0%'))->assertDontSee('тайёр');
    }

    public function test_search_survives_odd_input(): void
    {
        foreach (['', '?q=a', '?q[]=abc', '?q=%27%22%3Cscript%3Ealert(1)', '?q=yoqsoz'] as $query) {
            $this->get("/uz-UZ/search{$query}")->assertOk()->assertDontSee('<script>alert(1)', false);
        }
    }

    public function test_old_contact_address_redirects(): void
    {
        $this->get('/uz-UZ/kontakty')->assertStatus(301)->assertRedirect('/uz-UZ/contact');
        $this->get('/uz-UZ/contact')->assertOk()->assertSee('09:00–18:00');
    }

    public function test_editor_adds_slide_and_sees_poll(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::factory()->create()->assignRole('editor')->fresh());

        Livewire::test(CreateSlide::class)->fillForm(['title' => 'Янги', 'url' => 'javascript:alert(1)', 'image' => [UploadedFile::fake()->image('s.jpg', 1600, 640)]])
            ->call('create')->assertHasFormErrors(['url'])
            ->fillForm(['url' => '/news'])->call('create')->assertHasNoFormErrors();
        $this->assertNotNull(Slide::sole()->getFirstMedia('image'));

        PollVote::create(['answer' => 'best']);
        Livewire::test(PollStats::class)->assertSee('1 ta ovoz');
    }
}
