<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Livewire\Livewire;
use Tests\TestCase;

class AdminSessionTest extends TestCase
{
    use RefreshDatabase;

    /** Brauzerdagi kabi: kirish faqat sessiya cookie'si orqali, `actingAs` bunday xatoni yashirib qo'yadi. */
    public function test_livewire_request_keeps_the_user_signed_in(): void
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::factory()->create()->assignRole('editor');
        $employee = Employee::factory()->create();

        $session = $this->app['session']->driver();
        $session->start();
        Auth::guard('web')->login($user);
        $session->save();
        $sessionId = $session->getId();
        $cookie = config('session.cookie');
        $this->withCredentials()->withCookie($cookie, $sessionId);

        Auth::forgetGuards();
        $html = $this->get("/admin/employees/{$employee->id}/edit")->assertOk()->getContent();
        $this->assertSame(1, preg_match('/wire:snapshot="([^"]+)"/', $html, $matches));
        $snapshot = html_entity_decode($matches[1], ENT_QUOTES);

        Auth::forgetGuards();
        $this->postJson(Livewire::getUpdateUri(), [
            'components' => [['snapshot' => $snapshot, 'updates' => (object) [], 'calls' => []]],
        ], ['X-Livewire' => 'true'])->assertOk()->assertCookie($cookie, $sessionId);
    }
}
