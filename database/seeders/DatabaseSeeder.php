<?php

namespace Database\Seeders;

use App\Enums\MenuLocation;
use App\Enums\Role as RoleName;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

/** Tizim ishlashi uchun zarur boshlang'ich yozuvlar. Takror ishga tushirish xavfsiz. */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (RoleName::cases() as $role) {
            Role::findOrCreate($role->value, 'web');
        }

        Category::firstOrCreate(['slug' => 'news'], ['name' => [
            'uz-UZ' => 'Янгиликлар', 'oz-OZ' => 'Yangiliklar', 'ru-RU' => 'Новости', 'en' => 'News',
        ]]);

        Category::firstOrCreate(['slug' => 'document'], ['name' => [
            'uz-UZ' => 'Ҳужжатлар', 'oz-OZ' => 'Hujjatlar', 'ru-RU' => 'Документы', 'en' => 'Documents',
        ]]);

        MenuItem::firstOrCreate(['location' => MenuLocation::Main, 'url' => '/news'], ['label' => [
            'uz-UZ' => 'Янгиликлар', 'oz-OZ' => 'Yangiliklar', 'ru-RU' => 'Новости', 'en' => 'News',
        ]]);
    }
}
