<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum MenuLocation: string implements HasLabel
{
    case Main = 'main';
    case Top = 'top';
    case Social = 'social';
    case Links = 'links';

    public function getLabel(): string
    {
        return match ($this) {
            self::Main => 'Asosiy menyu',
            self::Top => 'Yuqori menyu',
            self::Social => 'Ijtimoiy tarmoqlar',
            self::Links => 'Foydali havolalar (bosh sahifa)',
        };
    }
}
