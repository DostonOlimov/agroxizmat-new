<?php

namespace App\Models;

use App\Models\Concerns\LogsChanges;
use App\Models\Concerns\UsesNewAlphabet;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Number;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;

#[Fillable(['document_section_id', 'title', 'description', 'url', 'issued_on', 'closes_on', 'is_published', 'sort'])]
class Document extends Model implements HasMedia
{
    use HasFactory, HasTranslations, InteractsWithMedia, LogsChanges, UsesNewAlphabet;

    public const EXTENSIONS = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png'];

    public const FILE_TYPES = [
        'application/pdf',
        'application/msword',
        'application/vnd.ms-excel',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'image/jpeg',
        'image/png',
    ];

    public array $translatable = ['title', 'description', 'url'];

    protected function casts(): array
    {
        return ['issued_on' => 'date', 'closes_on' => 'date', 'is_published' => 'boolean'];
    }

    /** Tartib raqami teng bo'lsa (admin yangi qo'shganda) yangisi yuqorida turadi. */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true)->orderBy('sort')->orderByDesc('id');
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(DocumentSection::class, 'document_section_id');
    }

    public function isClosed(): bool
    {
        return $this->closes_on !== null && $this->closes_on->endOfDay()->isPast();
    }

    /** Yuklangan fayl tashqi havoladan ustun turadi. */
    public function href(): ?string
    {
        return $this->getFirstMediaUrl('file') ?: ($this->url ?: null);
    }

    /** "PDF, 1.2 MB" yoki tashqi sayt nomi. */
    public function source(): ?string
    {
        if ($file = $this->getFirstMedia('file')) {
            return strtoupper($file->extension).', '.Number::fileSize($file->size, maxPrecision: 1);
        }

        return $this->url ? parse_url($this->url, PHP_URL_HOST) : null;
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('file')->singleFile()->acceptsMimeTypes(self::FILE_TYPES);
    }
}
