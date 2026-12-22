<?php

namespace App\Http\Controllers;

use App\Enums\MessageType;
use App\Http\Requests\StoreMessageRequest;
use App\Mail\NewMessageReceived;
use App\Models\Message;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class MessageController extends Controller
{
    private const MAX_PER_HOUR = 5;

    public function create(string $type): View
    {
        return view('site.message', ['type' => MessageType::from($type)]);
    }

    public function store(StoreMessageRequest $request): RedirectResponse
    {
        // Faqat to'g'ri to'ldirilgan xabarlar sanaladi: xato qilgan odam bloklanmaydi.
        $limitKey = 'messages:'.$request->ip();

        if (RateLimiter::tooManyAttempts($limitKey, self::MAX_PER_HOUR)) {
            throw ValidationException::withMessages(['body' => __('site.form.too_many')]);
        }

        $message = $this->save($request);
        RateLimiter::hit($limitKey, 3600);
        $this->notify($message);

        return back()->with('message_number', $message->number);
    }

    private function save(StoreMessageRequest $request): Message
    {
        $attachment = $request->file('attachment');
        $path = $attachment?->store('messages', Message::ATTACHMENT_DISK);

        // Fayl saqlanmasa, fuqaroga "qabul qilindi" deyish mumkin emas.
        throw_if($path === false, \RuntimeException::class, 'Biriktirilgan faylni saqlab bo\'lmadi.');

        try {
            return Message::create([
                ...$request->safe()->only(['name', 'email', 'phone', 'address', 'subject', 'body']),
                'type' => $request->messageType(),
                'attachment_path' => $path,
                'attachment_name' => $attachment ? mb_substr($attachment->getClientOriginalName(), -255) : null,
                'locale' => app()->getLocale(),
                'ip' => $request->ip(),
            ]);
        } catch (Throwable $exception) {
            $path && Storage::disk(Message::ATTACHMENT_DISK)->delete($path);

            throw $exception;
        }
    }

    /** Xabar allaqachon bazada, shuning uchun pochta xatosi foydalanuvchiga ta'sir qilmaydi. */
    private function notify(Message $message): void
    {
        if (blank(config('site.notify_email'))) {
            return;
        }

        try {
            Mail::to(config('site.notify_email'))->queue(new NewMessageReceived($message));
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
