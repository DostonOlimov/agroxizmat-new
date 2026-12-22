<?php

namespace App\Rules;

use App\Models\Branch;
use App\Models\DocumentSection;
use App\Models\Page;
use App\Models\Post;
use App\Models\Service;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Database\Eloquent\Model;

/**
 * Filial, xizmat, hujjat bo'limi, sahifa va yangiliklar bitta /{til}/{slug} manzilini bo'lishadi,
 * shuning uchun slug beshala jadvalda ham takrorlanmasligi kerak.
 */
class UniqueContentSlug implements ValidationRule
{
    public const RESERVED = ['news', 'category', 'contact', 'appeal', 'rukovodstvo', 'hududif-filliallar', 'documents', 'nd', 'opendata', 'davxarid', 'pryamoy', 'konstituciya', 'sapiente_delectus', 'uslugi reestr', 'aboutegov', 'about2', 'centeroffice', 'map', 'search', 'poll', 'kontakty', 'openreestr', 'service', 'album', 'video', 'site', 'admin', 'storage', 'up'];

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

        foreach ([Branch::class, DocumentSection::class, Page::class, Post::class, Service::class] as $model) {
            $query = $model::query()->where('slug', $value);

            if ($this->ignore instanceof $model) {
                $query->whereKeyNot($this->ignore->getKey());
            }

            if ($query->exists()) {
                $fail("Bu slug boshqa sahifa, filial, xizmat, hujjat bo'limi yoki yangilikda ishlatilgan.");

                return;
            }
        }
    }
}
