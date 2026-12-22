<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;

trait Publishable
{
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true)->where('published_at', '<=', now());
    }
}
