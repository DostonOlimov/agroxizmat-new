<?php

namespace App\Models;

use App\Models\Concerns\LogsChanges;
use App\Models\Concerns\Sortable;
use App\Models\Concerns\UsesNewAlphabet;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Translatable\HasTranslations;

/** Video YouTube'da turadi, saytda faqat muqova va havola ko'rsatiladi. */
#[Fillable(['title', 'url', 'is_visible', 'sort'])]
class Video extends Model implements HasMedia
{
    use HasFactory, HasTranslations, InteractsWithMedia, LogsChanges, Sortable, UsesNewAlphabet;

    public const URL_PATTERN = '~^https://(www\.youtube\.com/watch\?v=|youtu\.be/)[\w-]{11}([?&].*)?$~';

    public array $translatable = ['title'];

    protected function casts(): array
    {
        return ['is_visible' => 'boolean'];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile()->acceptsMimeTypes(Post::IMAGE_TYPES);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('card')->width(640)->format('webp')->nonQueued();
    }
}
