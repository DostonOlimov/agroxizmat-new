<?php

namespace App\Models;

use App\Enums\PollAnswer;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['answer'])]
class PollVote extends Model
{
    public const UPDATED_AT = null;

    protected function casts(): array
    {
        return ['answer' => PollAnswer::class];
    }

    /** @return array<string, array{count: int, percent: int}> javob => ovozlar */
    public static function results(): array
    {
        $counts = self::query()->toBase()->selectRaw('answer, count(*) as total')->groupBy('answer')->pluck('total', 'answer');
        $sum = max(1, $counts->sum());

        return collect(PollAnswer::cases())->mapWithKeys(fn (PollAnswer $answer): array => [$answer->value => [
            'count' => (int) $counts->get($answer->value, 0),
            'percent' => (int) round($counts->get($answer->value, 0) * 100 / $sum),
        ]])->all();
    }
}
