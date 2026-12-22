<?php

namespace App\Enums;

/** "Tashkilot xizmati sifatini baholang" so'rovnomasi javoblari. */
enum PollAnswer: string
{
    case Best = 'best';
    case Good = 'good';
    case Satisfactory = 'satisfactory';
    case Unsatisfactory = 'unsatisfactory';

    public function label(): string
    {
        return __("site.poll.answers.{$this->value}");
    }
}
