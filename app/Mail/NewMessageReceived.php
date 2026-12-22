<?php

namespace App\Mail;

use App\Filament\Resources\Messages\MessageResource;
use App\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Xodimga bildirishnoma. Shaxsiy ma'lumotlar xatga qo'shilmaydi, ular faqat panelda. */
class NewMessageReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public readonly Message $message) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: "Yangi xabar: {$this->message->number}");
    }

    public function content(): Content
    {
        // "message" nomi Blade xatlarida band, shuning uchun alohida o'zgaruvchilar beriladi.
        return new Content(text: 'mail.new-message', with: [
            'type' => $this->message->type->getLabel(),
            'number' => $this->message->number,
            'date' => $this->message->created_at->format('d.m.Y H:i'),
            'url' => MessageResource::getUrl('edit', ['record' => $this->message], panel: 'admin'),
        ]);
    }
}
