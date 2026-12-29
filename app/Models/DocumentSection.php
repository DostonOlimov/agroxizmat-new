<?php

namespace App\Models;

use App\Enums\DocumentGroup;
use App\Models\Concerns\LogsChanges;
use App\Models\Concerns\UsesNewAlphabet;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

#[Fillable(['group', 'slug', 'title', 'description', 'is_visible', 'sort'])]
class DocumentSection extends Model
{
    use HasFactory, HasTranslations, LogsChanges, UsesNewAlphabet;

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

    /** @return array{Collection<int, Document>, Collection<int, Document>} amaldagi va muddati o'tgan hujjatlar */
    public function publishedDocuments(): array
    {
        return $this->documents()->published()->with('media')->get()
            ->partition(fn (Document $document): bool => ! $document->isClosed())->all();
    }
}
