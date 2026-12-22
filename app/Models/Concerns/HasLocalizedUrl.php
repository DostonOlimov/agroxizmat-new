<?php

namespace App\Models\Concerns;

/** url ustuni bor modellar uchun. */
trait HasLocalizedUrl
{
    /** Ichki yo'llarga joriy til prefiksini qo'shadi: /news -> /uz-UZ/news. */
    public function href(): string
    {
        return str_starts_with($this->url, '/')
            ? url(app()->getLocale().rtrim($this->url, '/'))
            : $this->url;
    }
}
