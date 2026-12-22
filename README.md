# agroxizmat.uz

"Qishloq xo'jaligi mahsulotlari sifatini baholash markazi" davlat muassasasining sayti. Laravel 13, Filament 5, MySQL, 4 til.

- Admin panel: `/admin`. Birinchi foydalanuvchi: `php artisan admin:create pochta@agroxizmat.uz`
- Serverga o'rnatish, yangilash, zaxira nusxa va tiklash: [docs/SERVER.md](docs/SERVER.md)

## Mahalliy ishga tushirish

```bash
composer install
cp .env.example .env && php artisan key:generate   # keyin .env'da bazani ko'rsating
npm ci && npm run build
php artisan migrate --seed
php artisan storage:link
```

Tarkib tayyor baza va `storage/app/public` nusxasidan olinadi. Noldan to'ldirish uchun eski baza va `uploads` papkasi kerak, tartibi muhim:

```bash
php artisan legacy:import
for s in StaffSeeder DocumentSeeder ServiceSeeder AboutSeeder HomeSeeder NewsSeeder; do php artisan db:seed --class=$s; done
```

Tekshirish: `php artisan test` va `vendor/bin/pint --test`.
