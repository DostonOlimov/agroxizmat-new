<?php

use App\Models\Branch;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Eski saytdan ko'chgan "bino rasmlari" aslida markazning eski nomi yozilgan video kadrlari.
 * Fayllar o'chirilmaydi, faqat sahifada ko'rsatilmaydigan to'plamga o'tkaziladi.
 */
return new class extends Migration
{
    private const FILES = [
        'uoldgldsrnos.jpg', 'bezymannyj.jpg', 'buxor.jpg', 'ggg.jpg', 'kkkhujh.jpg',
        'zxzxzxx.jpg', 'cvcvcdcv.jpg', 'ucuk.jpg', 'z.jpg', 'sadsdfgdgd.jpg',
        'lokl.jpg', 'lljjhjhg.jpg', 'scsc.jpg',
    ];

    public function up(): void
    {
        $this->move('building', 'building_archive');
    }

    public function down(): void
    {
        $this->move('building_archive', 'building');
    }

    private function move(string $from, string $to): void
    {
        DB::table('media')
            ->where('model_type', (new Branch)->getMorphClass())
            ->where('collection_name', $from)
            ->whereIn('file_name', self::FILES)
            ->update(['collection_name' => $to]);
    }
};
