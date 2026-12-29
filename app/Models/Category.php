<?php

namespace App\Models;

use App\Models\Concerns\LogsChanges;
use App\Models\Concerns\UsesNewAlphabet;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

#[Fillable(['slug', 'name', 'description', 'is_visible', 'sort'])]
class Category extends Model
{
    use HasFactory, HasTranslations, LogsChanges, UsesNewAlphabet;

    public array $translatable = ['name', 'description'];

    protected function casts(): array
    {
        return ['is_visible' => 'boolean'];
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }
}
