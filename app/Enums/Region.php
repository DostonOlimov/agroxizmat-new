<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/** Qiymatlar resources/maps/uzbekistan.json dagi hudud kodlariga mos. */
enum Region: string implements HasLabel
{
    case Karakalpakstan = 'UZ-QR';
    case Andijan = 'UZ-AN';
    case Bukhara = 'UZ-BU';
    case Jizzakh = 'UZ-JI';
    case Kashkadarya = 'UZ-QA';
    case Navoi = 'UZ-NW';
    case Namangan = 'UZ-NG';
    case Samarkand = 'UZ-SA';
    case Syrdarya = 'UZ-SI';
    case Surkhandarya = 'UZ-SU';
    case TashkentRegion = 'UZ-TO';
    case TashkentCity = 'UZ-TK';
    case Fergana = 'UZ-FA';
    case Khorezm = 'UZ-XO';

    public function getLabel(): string
    {
        return match ($this) {
            self::Karakalpakstan => "Qoraqalpog'iston",
            self::Andijan => 'Andijon',
            self::Bukhara => 'Buxoro',
            self::Jizzakh => 'Jizzax',
            self::Kashkadarya => 'Qashqadaryo',
            self::Navoi => 'Navoiy',
            self::Namangan => 'Namangan',
            self::Samarkand => 'Samarqand',
            self::Syrdarya => 'Sirdaryo',
            self::Surkhandarya => 'Surxondaryo',
            self::TashkentRegion => 'Toshkent viloyati',
            self::TashkentCity => 'Toshkent shahri',
            self::Fergana => "Farg'ona",
            self::Khorezm => 'Xorazm',
        };
    }
}
