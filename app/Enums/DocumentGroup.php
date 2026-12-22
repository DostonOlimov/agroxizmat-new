<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/** Saytdagi nomlari: lang/{til}/site.php, document_groups. */
enum DocumentGroup: string implements HasLabel
{
    case Normative = 'normative';
    case Services = 'services';
    case Activity = 'activity';
    case Announcements = 'announcements';

    public function getLabel(): string
    {
        return match ($this) {
            self::Normative => "Me'yoriy hujjatlar",
            self::Services => "Xizmatlar bo'yicha hujjatlar",
            self::Activity => "Markaz faoliyati va ochiq ma'lumotlar",
            self::Announcements => "E'lonlar",
        };
    }
}
