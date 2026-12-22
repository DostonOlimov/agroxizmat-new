<?php

namespace App\Legacy;

class ImportReport
{
    /** @var array<string, array<string, int>> */
    public array $counts = [];

    /** @var list<string> */
    public array $warnings = [];

    public function count(string $section, string $result): void
    {
        $this->counts[$section][$result] = ($this->counts[$section][$result] ?? 0) + 1;
    }

    public function warn(string $message): void
    {
        if (! in_array($message, $this->warnings, true)) {
            $this->warnings[] = $message;
        }
    }
}
