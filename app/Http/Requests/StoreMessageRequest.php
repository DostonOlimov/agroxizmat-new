<?php

namespace App\Http\Requests;

use App\Enums\MessageType;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreMessageRequest extends FormRequest
{
    /** Odam ko'rmaydigan maydon: faqat botlar to'ldiradi. */
    public const HONEYPOT = 'confirm_code';

    public function messageType(): MessageType
    {
        return MessageType::from($this->route('type'));
    }

    /** @return array<string, array<int, ValidationRule|string>> */
    public function rules(): array
    {
        $rules = [
            self::HONEYPOT => ['prohibited'],
            'name' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:10000'],
        ];

        if ($this->messageType() === MessageType::Contact) {
            return $rules + ['email' => ['required', 'email', 'max:255']];
        }

        return $rules + [
            'phone' => ['required', 'string', 'max:30', 'regex:/^\+?[\d\s()\-]{7,}$/'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            // mimes faylning ichini, extensions nomini tekshiradi: ikkalasi ham kerak.
            'attachment' => ['nullable', 'file', 'max:10240', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'extensions:pdf,doc,docx,jpg,jpeg,png'],
        ];
    }
}
