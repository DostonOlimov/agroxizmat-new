<?php

namespace Tests\Feature;

use App\Enums\MessageStatus;
use App\Enums\MessageType;
use App\Filament\Resources\Messages\Pages\EditMessage;
use App\Http\Requests\StoreMessageRequest;
use App\Mail\NewMessageReceived;
use App\Models\Message;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

class MessageTest extends TestCase
{
    use RefreshDatabase;

    private const APPEAL = [
        'name' => 'Алиев Вали', 'phone' => '+998 90 123-45-67', 'address' => 'Тошкент', 'subject' => 'Сертификат', 'body' => 'Мурожаат матни',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);
        Storage::fake('local');
        Mail::fake();
        config(['site.notify_email' => 'xodim@example.uz']);
    }

    private function pdf(string $name = 'ariza.pdf'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, "%PDF-1.4\n1 0 obj\n<<>>\nendobj\n%%EOF");
    }

    public static function forms(): array
    {
        return [
            ['uz-UZ/contact', 'Алоқа'], ['oz-OZ/contact', 'Aloqa'], ['ru-RU/appeal', 'Отправить обращение'], ['en/appeal', 'Submit an appeal'],
        ];
    }

    #[DataProvider('forms')]
    public function test_forms_open(string $url, string $title): void
    {
        $this->get("/$url")->assertOk()->assertSee($title)->assertDontSee('site.form.');
    }

    public function test_old_contact_url_redirects(): void
    {
        $this->get('/uz-UZ/site/contact')->assertStatus(301)->assertRedirect('/uz-UZ/contact');
    }

    public function test_contact_message_is_stored_and_staff_notified(): void
    {
        $this->from('/ru-RU/contact')->post('/ru-RU/contact', ['name' => 'Иван', 'email' => 'ivan@example.uz', 'body' => 'Вопрос'])
            ->assertRedirect('/ru-RU/contact')->assertSessionHas('message_number', 'A-'.now()->year.'-000001');

        $message = Message::sole();
        $this->assertSame([MessageType::Contact, MessageStatus::New, 'ru-RU'], [$message->type, $message->status, $message->locale]);
        Mail::assertQueued(NewMessageReceived::class, fn ($mail) => $mail->hasTo('xodim@example.uz'));
        $this->get('/ru-RU/contact')->assertSee('A-'.now()->year.'-000001');
    }

    public function test_appeal_attachment_is_private(): void
    {
        $this->post('/uz-UZ/appeal', [...self::APPEAL, 'attachment' => $this->pdf()])->assertSessionHasNoErrors();

        $message = Message::sole();
        $this->assertSame('ariza.pdf', $message->attachment_name);
        $this->assertStringNotContainsString('ariza', $message->attachment_path);
        Storage::disk('local')->assertExists($message->attachment_path);
        $this->get('/storage/'.$message->attachment_path)->assertForbidden();
    }

    public function test_notification_contains_no_personal_data(): void
    {
        $message = Message::factory()->create(self::APPEAL);
        $mail = new NewMessageReceived($message);

        $mail->assertSeeInText($message->number);
        $mail->assertSeeInText("/admin/messages/{$message->id}/edit");
        $mail->assertDontSeeInText('Алиев');
        $mail->assertDontSeeInText('Мурожаат матни');
    }

    public function test_message_survives_mail_failure(): void
    {
        Mail::shouldReceive('to')->andThrow(new RuntimeException('SMTP'));

        $this->post('/uz-UZ/appeal', self::APPEAL)->assertSessionHas('message_number');
        $this->assertSame(1, Message::count());
    }

    public function test_required_fields_and_localised_errors(): void
    {
        $this->post('/ru-RU/appeal', [])->assertSessionHasErrors([
            'name' => 'Заполните поле «Ф.И.О.».', 'phone', 'address', 'subject', 'body',
        ]);
        $this->post('/uz-UZ/contact', ['name' => 'A', 'body' => 'B', 'email' => 'xato'])->assertSessionHasErrors('email');
        $this->assertSame(0, Message::count());
    }

    public static function badFiles(): array
    {
        return [
            'php' => ['shell.php', '<?php echo 1;'],
            'php pdf nomi bilan' => ['ariza.pdf', '<?php echo 1;'],
            'pdf php nomi bilan' => ['ariza.php', "%PDF-1.4\n%%EOF"],
            'html' => ['a.html', '<script>1</script>'],
        ];
    }

    #[DataProvider('badFiles')]
    public function test_bad_attachments_are_rejected(string $name, string $content): void
    {
        // UploadedFile::fake() turini fayl nomidan aniqlaydi, shuning uchun bu yerda haqiqiy fayl kerak.
        $path = tempnam(sys_get_temp_dir(), 'msg');
        file_put_contents($path, $content);

        $this->post('/uz-UZ/appeal', [...self::APPEAL, 'attachment' => new UploadedFile($path, $name, test: true)])
            ->assertSessionHasErrors('attachment');
        $this->assertSame([], Storage::disk('local')->allFiles());
        $this->assertSame(0, Message::count());
    }

    public function test_honeypot_blocks_bots_without_false_success(): void
    {
        $this->post('/uz-UZ/appeal', [...self::APPEAL, StoreMessageRequest::HONEYPOT => 'x'])
            ->assertSessionHasErrors()->assertSessionMissing('message_number');
        $this->assertSame(0, Message::count());
    }

    public function test_rate_limit_counts_only_accepted_messages(): void
    {
        for ($i = 0; $i < 6; $i++) {
            $this->post('/uz-UZ/appeal', []);
        }
        for ($i = 0; $i < 5; $i++) {
            $this->post('/uz-UZ/appeal', self::APPEAL)->assertSessionHasNoErrors();
        }
        $this->post('/uz-UZ/appeal', self::APPEAL)->assertSessionHasErrors('body');
        $this->assertSame(5, Message::count());
    }

    public function test_only_admin_sees_messages(): void
    {
        $message = Message::factory()->create();
        $editor = User::factory()->create()->assignRole('editor')->fresh();
        $admin = User::factory()->create()->assignRole('admin')->fresh();

        $this->actingAs($editor)->get('/admin/messages')->assertForbidden();
        $this->actingAs($editor)->get("/admin/messages/{$message->id}/edit")->assertForbidden();
        $this->actingAs($admin)->get('/admin/messages')->assertOk()->assertSee($message->number);
        $this->actingAs($admin)->get("/admin/messages/{$message->id}/edit")->assertOk()->assertSee($message->body);
    }

    public function test_admin_changes_status_and_downloads_attachment(): void
    {
        Storage::disk('local')->put('messages/x.pdf', 'PDF');
        $message = Message::factory()->create(['attachment_path' => 'messages/x.pdf', 'attachment_name' => 'ariza.pdf']);
        $this->actingAs(User::factory()->create()->assignRole('admin')->fresh());

        Livewire::test(EditMessage::class, ['record' => $message->id])
            ->fillForm(['status' => 'done', 'note' => 'Javob berildi'])->call('save')->assertHasNoFormErrors()
            ->callAction('download')->assertFileDownloaded('ariza.pdf');

        $fresh = $message->fresh();
        $this->assertSame([MessageStatus::Done, $message->body], [$fresh->status, $fresh->body]);
        $this->assertStringNotContainsString($message->phone, (string) json_encode(DB::table('activity_log')->get()));
    }
}
