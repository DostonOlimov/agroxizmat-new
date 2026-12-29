<?php

namespace App\Models;

use App\Models\Concerns\LogsChanges;
use App\Models\Concerns\UsesNewAlphabet;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Translatable\HasTranslations;

#[Fillable(['service_id', 'heading', 'name', 'unit', 'amount', 'currency', 'sort'])]
class ServicePrice extends Model
{
    use HasFactory, HasTranslations, LogsChanges, UsesNewAlphabet;

    /** Saytdagi nomlari: lang/{til}/site.php, currencies. */
    public const CURRENCIES = ['UZS' => 'söm', 'USD' => 'AQŞ dollari'];

    public array $translatable = ['heading', 'name', 'unit'];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2'];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /** "553 813,50 сўм"; tiyin bo'lmasa kasr qismi yozilmaydi. */
    public function formatted(): string
    {
        $decimals = str_ends_with($this->amount, '.00') ? 0 : 2;

        return number_format((float) $this->amount, $decimals, ',', "\u{A0}")."\u{A0}".__("site.currencies.{$this->currency}");
    }
}
