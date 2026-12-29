<?php

namespace App\Models;

use App\Enums\Region;
use App\Models\Concerns\LogsChanges;
use App\Models\Concerns\UsesNewAlphabet;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Translatable\HasTranslations;

#[Fillable(['region', 'slug', 'name', 'address', 'working_hours', 'phone', 'email', 'latitude', 'longitude', 'is_visible', 'sort'])]
class Branch extends Model implements HasMedia
{
    use HasFactory, HasTranslations, InteractsWithMedia, LogsChanges, UsesNewAlphabet;

    /** public/images/branches ichidagi suratlar soni. */
    private const FIELD_PHOTOS = 4;

    public array $translatable = ['name', 'address', 'working_hours'];

    protected function casts(): array
    {
        return [
            'region' => Region::class,
            'latitude' => 'float',
            'longitude' => 'float',
            'is_visible' => 'boolean',
        ];
    }

    #[Scope]
    protected function visible(Builder $query): void
    {
        $query->where('is_visible', true)->orderBy('sort')->orderBy('id');
    }

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }

    public function mapUrl(): ?string
    {
        return $this->latitude && $this->longitude
            ? "https://www.openstreetmap.org/?mlat={$this->latitude}&mlon={$this->longitude}#map=16/{$this->latitude}/{$this->longitude}"
            : null;
    }

    /** Bino surati yuklanmagan bo'lsa, o'rniga dala suratlaridan biri chiqadi. */
    public function coverUrl(): string
    {
        return $this->getFirstMediaUrl('building', 'card')
            ?: asset('images/branches/'.($this->sort % self::FIELD_PHOTOS + 1).'.webp');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('building')->singleFile()->acceptsMimeTypes(Post::IMAGE_TYPES);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('card')->width(800)->format('webp')->nonQueued();
    }
}
