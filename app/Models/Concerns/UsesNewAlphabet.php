<?php

namespace App\Models\Concerns;

use App\Support\UzbekLatin;

/** Tarjimali modellar uchun: eski lotin alifbosida kiritilgan o'zbekcha matn saqlashda yangi alifboga o'tadi. */
trait UsesNewAlphabet
{
    protected static function bootUsesNewAlphabet(): void
    {
        static::saving(fn (self $model) => $model->modernizeTranslations());
    }

    /** Faqat o'zgargan maydonlarga tegadi; havolalar (url) matn emas. */
    public function modernizeTranslations(): void
    {
        foreach (array_diff($this->getTranslatableAttributes(), ['url']) as $attribute) {
            if (! $this->isDirty($attribute)) {
                continue;
            }

            foreach ($this->getTranslations($attribute, ['oz-OZ', 'uz-UZ']) as $locale => $text) {
                if (is_string($text) && ($modern = UzbekLatin::modernize($text)) !== $text) {
                    $this->setTranslation($attribute, $locale, $modern);
                }
            }
        }
    }
}
