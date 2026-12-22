<?php

namespace App\Models;

use App\Enums\MessageStatus;
use App\Enums\MessageType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

/** Fuqarodan kelgan xabar: aloqa formasi yoki rasmiy murojaat. */
#[Fillable(['type', 'status', 'name', 'email', 'phone', 'address', 'subject', 'body', 'attachment_path', 'attachment_name', 'note', 'locale', 'ip'])]
class Message extends Model
{
    use HasFactory, LogsActivity;

    /** Biriktirilgan fayllar ochiq papkada emas, faqat admin panel orqali olinadi. */
    public const ATTACHMENT_DISK = 'local';

    protected $attributes = ['status' => 'new'];

    protected function casts(): array
    {
        return ['type' => MessageType::class, 'status' => MessageStatus::class];
    }

    /** Fuqaroga ko'rsatiladigan raqam, masalan M-2026-000012. */
    protected function number(): Attribute
    {
        return Attribute::get(fn (): string => sprintf(
            '%s-%s-%06d', $this->type === MessageType::Appeal ? 'M' : 'A', $this->created_at->year, $this->id,
        ));
    }

    /** Jurnalga shaxsiy ma'lumot emas, faqat ko'rib chiqish jarayoni yoziladi. */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logOnly(['status', 'note'])->logOnlyDirty()->dontLogEmptyChanges();
    }
}
