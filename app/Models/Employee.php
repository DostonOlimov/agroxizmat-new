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
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Translatable\HasTranslations;

#[Fillable(['branch_id', 'is_leader', 'name', 'position', 'reception', 'phone', 'email', 'page_slug', 'is_visible', 'sort'])]
class Employee extends Model implements HasMedia
{
    use HasFactory, HasTranslations, InteractsWithMedia, LogsChanges, UsesNewAlphabet;

    public array $translatable = ['name', 'position', 'reception'];

    protected function casts(): array
    {
        return ['is_leader' => 'boolean', 'is_visible' => 'boolean'];
    }

    #[Scope]
    protected function visible(Builder $query): void
    {
        $query->where('is_visible', true)->orderBy('sort')->orderBy('id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    /** Tarjimai hol sahifasi. Chop etilmagan yoki hali ko'chirilmagan bo'lsa null. */
    public function biography(): BelongsTo
    {
        return $this->belongsTo(Page::class, 'page_slug', 'slug')->published();
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('photo')->singleFile()->acceptsMimeTypes(Post::IMAGE_TYPES);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('card')->width(400)->format('webp')->nonQueued();
    }
}
