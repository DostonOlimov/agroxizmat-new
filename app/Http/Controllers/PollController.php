<?php

namespace App\Http\Controllers;

use App\Enums\PollAnswer;
use App\Models\PollVote;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PollController extends Controller
{
    public const COOKIE = 'poll_voted';

    /** Bir brauzerdan 30 kunda bitta ovoz. Bu rasmiy ovoz berish emas, shuning uchun cookie yetarli. */
    public function __invoke(Request $request): RedirectResponse
    {
        $back = redirect()->to(route('home').'#poll');

        if ($request->hasCookie(self::COOKIE)) {
            return $back;
        }

        PollVote::create($request->validate(['answer' => ['required', Rule::enum(PollAnswer::class)]]));

        return $back->withCookie(cookie(self::COOKIE, '1', 60 * 24 * 30));
    }
}
