<?php

namespace App\Models;

use App\Models\Concerns\LogsChanges;
use App\Models\Concerns\Sortable;
use App\Models\Concerns\UsesNewAlphabet;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

#[Fillable(['slug', 'title', 'summary', 'content', 'price_note', 'document_section_id', 'norms_section_id', 'is_visible', 'sort'])]
class Service extends Model
{
    use HasFactory, HasTranslations, LogsChanges, Sortable, UsesNewAlphabet;

    public array $translatable = ['title', 'summary', 'content', 'price_note'];

    protected function casts(): array
    {
        return ['is_visible' => 'boolean'];
    }

    public function prices(): HasMany
    {
        return $this->hasMany(ServicePrice::class)->orderBy('sort')->orderBy('id');
    }

    public function documentSection(): BelongsTo
    {
        return $this->belongsTo(DocumentSection::class);
    }

    public function normsSection(): BelongsTo
    {
        return $this->belongsTo(DocumentSection::class, 'norms_section_id');
    }
}
