<?php

namespace App\Support;

use Illuminate\Support\Facades\File;

class RegionMap
{
    /** @return list<array{code: string, d: string}> */
    public static function regions(): array
    {
        return once(fn (): array => File::json(resource_path('maps/uzbekistan.json')));
    }
}
