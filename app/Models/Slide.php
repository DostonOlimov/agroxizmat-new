<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedUrl;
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

/** Bosh sahifadagi katta rasm. Sarlavha va havola ixtiyoriy. */
#[Fillable(['title', 'url', 'is_visible', 'sort'])]
class Slide extends Model implements HasMedia
{
    use HasFactory, HasLocalizedUrl, HasTranslations, InteractsWithMedia, LogsChanges, Sortable, UsesNewAlphabet;

    public array $translatable = ['title'];

    protected function casts(): array
    {
        return ['is_visible' => 'boolean'];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('image')->singleFile()->acceptsMimeTypes(Post::IMAGE_TYPES);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('wide')->width(1600)->format('webp')->nonQueued();
    }
}
