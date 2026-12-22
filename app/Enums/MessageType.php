<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum MessageType: string implements HasLabel
{
    case Contact = 'contact';
    case Appeal = 'appeal';

    public function getLabel(): string
    {
        return match ($this) {
            self::Contact => 'Aloqa',
            self::Appeal => 'Murojaat',
        };
    }
}
