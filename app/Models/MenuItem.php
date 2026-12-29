<?php

namespace App\Models;

use App\Enums\MenuLocation;
use App\Models\Concerns\HasLocalizedUrl;
use App\Models\Concerns\LogsChanges;
use App\Models\Concerns\UsesNewAlphabet;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

#[Fillable(['location', 'parent_id', 'label', 'url', 'is_visible', 'sort'])]
class MenuItem extends Model
{
    use HasFactory, HasLocalizedUrl, HasTranslations, LogsChanges, UsesNewAlphabet;

    /** Ichki yo'l, langar, http(s), tel yoki mailto; javascript: va //host rad etiladi. */
    public const URL_PATTERN = '~^(#.*|/(?!/).*|https?://.+|tel:.+|mailto:.+)$~i';

    public array $translatable = ['label'];

    protected function casts(): array
    {
        return [
            'location' => MenuLocation::class,
            'is_visible' => 'boolean',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->where('is_visible', true)->orderBy('sort');
    }

    /** @return Collection<int, self> */
    public static function tree(MenuLocation $location): Collection
    {
        return self::query()
            ->where('location', $location)
            ->whereNull('parent_id')
            ->where('is_visible', true)
            ->with('children')
            ->orderBy('sort')
            ->get();
    }
}
