<?php

namespace App\Support;

use Illuminate\Translation\FileLoader;

/** Filament paketining o'zbekcha tarjimalari eski alifboda: yuklanayotganda yangi alifboga o'tkaziladi. */
class TranslationLoader extends FileLoader
{
    /** @return array<string, mixed> */
    protected function loadNamespaced($locale, $group, $namespace): array
    {
        $lines = parent::loadNamespaced($locale, $group, $namespace);

        if ($locale === 'uz') {
            array_walk_recursive($lines, function (mixed &$line): void {
                $line = is_string($line) ? UzbekLatin::modernize($line) : $line;
            });
        }

        return $lines;
    }
}
