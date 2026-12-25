<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Markazning asosiy telefon raqami almashdi: menyu, sahifa matnlari va xodimlar yozuvidagi eski raqam yangilanadi.
 */
return new class extends Migration
{
    private const OLD = ['+998 71 244-87-49', '+998712448749'];

    private const NEW = ['+998 55 511-23-32', '+998555112332'];

    private const COLUMNS = ['menu_items' => ['label', 'url'], 'pages' => ['content'], 'employees' => ['phone']];

    public function up(): void
    {
        $this->swap(self::OLD, self::NEW);
    }

    public function down(): void
    {
        $this->swap(self::NEW, self::OLD);
    }

    /**
     * @param  list<string>  $from
     * @param  list<string>  $to
     */
    private function swap(array $from, array $to): void
    {
        foreach (self::COLUMNS as $table => $columns) {
            foreach (DB::table($table)->get(['id', ...$columns]) as $row) {
                $old = collect((array) $row)->only($columns)->filter(fn (?string $value): bool => $value !== null);
                $changed = $old->map(fn (string $value): string => str_replace($from, $to, $value))->diffAssoc($old);

                if ($changed->isNotEmpty()) {
                    DB::table($table)->where('id', $row->id)->update($changed->all());
                }
            }
        }
    }
};
