<?php

namespace App\Filament\Widgets;

use App\Enums\PollAnswer;
use App\Models\PollVote;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PollStats extends StatsOverviewWidget
{
    protected ?string $heading = 'Sörovnoma: taşkilot xizmati sifati';

    protected ?string $pollingInterval = null;

    protected function getStats(): array
    {
        $labels = ['best' => "A'lo", 'good' => 'Yaxşi', 'satisfactory' => 'Qoniqarli', 'unsatisfactory' => 'Qoniqarsiz'];
        $results = PollVote::results();

        return array_map(fn (PollAnswer $answer): Stat => Stat::make($labels[$answer->value], $results[$answer->value]['count'].' ta ovoz')
            ->description($results[$answer->value]['percent'].'%'), PollAnswer::cases());
    }
}
