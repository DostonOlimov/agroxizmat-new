<?php

namespace App\Rules;

use App\Models\Branch;
use App\Models\DocumentSection;
use App\Models\Page;
use App\Models\Post;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Database\Eloquent\Model;

/**
 * Filial, hujjat bo'limi, sahifa va yangiliklar bitta /{til}/{slug} manzilini bo'lishadi,
 * shuning uchun slug to'rtala jadvalda ham takrorlanmasligi kerak.
 */
class UniqueContentSlug implements ValidationRule
{
    public const RESERVED = ['news', 'category', 'contact', 'appeal', 'rukovodstvo', 'hududif-filliallar', 'documents', 'nd', 'opendata', 'davxarid', 'pryamoy', 'konstituciya', 'sapiente_delectus', 'site', 'admin', 'storage', 'up'];

    public const PATTERN = '[\pL\pN_ \-]+';

    public function __construct(private readonly ?Model $ignore = null) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! preg_match('/^'.self::PATTERN.'$/u', (string) $value)) {
            $fail("Slug faqat harf, raqam, chiziqcha va pastki chiziqdan iborat bo'lishi mumkin.");

            return;
        }

        if (in_array(mb_strtolower($value), self::RESERVED, true)) {
            $fail('Bu slug tizim uchun band qilingan.');

            return;
        }

        foreach ([Branch::class, DocumentSection::class, Page::class, Post::class] as $model) {
            $query = $model::query()->where('slug', $value);

            if ($this->ignore instanceof $model) {
                $query->whereKeyNot($this->ignore->getKey());
            }

            if ($query->exists()) {
                $fail("Bu slug boshqa sahifa, filial, hujjat bo'limi yoki yangilikda ishlatilgan.");

                return;
            }
        }
    }
}
