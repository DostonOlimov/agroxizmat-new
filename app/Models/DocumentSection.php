<?php

namespace App\Models;

use App\Enums\DocumentGroup;
use App\Models\Concerns\LogsChanges;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

#[Fillable(['group', 'slug', 'title', 'description', 'is_visible', 'sort'])]
class DocumentSection extends Model
{
    use HasFactory, HasTranslations, LogsChanges;

    public array $translatable = ['title', 'description'];

    protected function casts(): array
    {
        return ['group' => DocumentGroup::class, 'is_visible' => 'boolean'];
    }

    #[Scope]
    protected function visible(Builder $query): void
    {
        $query->where('is_visible', true)->orderBy('sort')->orderBy('id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }
}
