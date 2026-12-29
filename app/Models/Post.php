<?php

namespace App\Models;

use App\Models\Concerns\LogsChanges;
use App\Models\Concerns\Publishable;
use App\Models\Concerns\UsesNewAlphabet;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Translatable\HasTranslations;

#[Fillable(['category_id', 'slug', 'title', 'content', 'is_published', 'published_at'])]
class Post extends Model implements HasMedia
{
    use HasFactory, HasTranslations, InteractsWithMedia, LogsChanges, Publishable, UsesNewAlphabet;

    public const IMAGE_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

    public array $translatable = ['title', 'content'];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile()->acceptsMimeTypes(self::IMAGE_TYPES);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('card')->width(640)->format('webp')->nonQueued();
    }
}
