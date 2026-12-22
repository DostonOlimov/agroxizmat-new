# Serverga o'rnatish

## Talablar

- PHP 8.3 yoki yangiroq (8.4 tavsiya etiladi): `pdo_mysql`, `mbstring`, `intl`, `gd` (WebP bilan), `exif`, `fileinfo`, `zip`, `bcmath`
- MySQL 5.7.8+ (8.0 tavsiya etiladi), `mysqldump`
- Composer 2, SSH va cron. Node.js serverda shart emas
- Bo'sh joy: kamida 10 GB (rasmlar 0,5 GB, zaxira nusxalar 5 GB gacha)
- PHP sozlamalari: `memory_limit=256M`, `upload_max_filesize=20M`, `post_max_size=64M`

## 1. Boshlashdan oldin

Eski server 2022-yilda buzilgan. Shuning uchun:

1. Yangi saytni **toza domen papkasiga yoki yangi serverga** o'rnating, eski fayllar ustiga yozmang.
2. Eski saytdan hech qanday PHP faylni ko'chirmang. Kerakli rasm va hujjatlar tekshirilib olingan.
3. Hosting paneli, FTP, SSH, baza va pochta parollarini almashtiring.
4. Eski saytning to'liq nusxasini (fayllar va baza) alohida joyda saqlab qo'ying.

## 2. Birinchi o'rnatish

Avval sinov domenida (masalan `new.agroxizmat.uz`) qiling, domenni oxirida almashtirasiz.

1. Kodni web-papkadan tashqariga joylang. **Domenning hujjat papkasi (document root) `public` bo'lishi shart**, aks holda `.env` ochilib qoladi.
2. Kompyuterda `npm ci && npm run build` qiling va `public/build` papkasini yuklang (u Git'da yo'q).
3. `.env.production.example` dan `.env` yarating, `<...>` qatorlarni to'ldiring, `chmod 600 .env`.
4. Tarkibni ko'chiring: kompyuterdagi `agroxizmat_new` bazasining dampi va `storage/app/public` papkasi.
5. O'rnating (Plesk uchun PHP yo'li ko'rsatilgan):

```bash
export PHP=/opt/plesk/php/8.4/bin/php
$PHP $(command -v composer) install --no-dev --optimize-autoloader
$PHP artisan key:generate
mysql -u FOYDALANUVCHI -p BAZA < agroxizmat_new.sql
$PHP artisan migrate --force
$PHP artisan storage:link
$PHP artisan optimize && $PHP artisan filament:optimize
```

6. `storage` va `bootstrap/cache` papkalariga web-server foydalanuvchisi yoza olishi kerak.
7. Cron (Plesk: Scheduled Tasks), har daqiqada:

```
* * * * * cd /LOYIHA/PAPKASI && /opt/plesk/php/8.4/bin/php artisan schedule:run >/dev/null 2>&1
```

Cron ishlamasa, murojaatlar haqida xat kelmaydi va zaxira nusxa olinmaydi.

8. `$PHP artisan admin:create pochta@agroxizmat.uz`. Mahalliy bazadan kelgan sinov foydalanuvchisini (`admin@uzteh`) bazadagi `users` jadvalidan o'chiring. Birinchi kirishda ikki bosqichli himoya so'raladi, zaxira kodlarni saqlang.

> `.env` o'zgarsa, albatta `php artisan optimize` ni qayta ishga tushiring.
> `APP_KEY` ni keyin almashtirmang: ikki bosqichli himoya kalitlari o'qilmay qoladi.

### nginx o'zi fayl bersa

Plesk'da nginx rasmlarni Apache'siz beradi va `.htaccess` ni o'qimaydi. "Additional nginx directives" ga qo'shing:

```nginx
location ~* ^/storage/.*\.(php\d?|phtml|phar|phps|cgi|pl|py|sh)(/|$) { return 403; }
location ~ /\.(?!well-known/) { return 403; }
```

## 3. Domenni almashtirishdan oldin tekshirish

- [ ] `https://.../.env` va `https://.../storage/x.php` 403 yoki 404 beradi
- [ ] Bosh sahifa, yangilik, filial, hujjat 4 tilda ochiladi, rasmlar ko'rinadi
- [ ] "Murojaat" formasidan sinov xabari yuborildi: admin panelda ko'rindi va xat keldi
- [ ] `php artisan backup:run` xatosiz tugadi, `php artisan backup:list` nusxani ko'rsatdi
- [ ] Arxiv boshqa kompyuterda parol bilan ochildi
- [ ] Jonli saytga keyin qo'shilgan yangiliklar ko'chirildi

Domen almashgach: `.env` da `APP_URL=https://agroxizmat.uz`, `php artisan optimize`, SSL sertifikat va HTTP'dan HTTPS'ga yo'naltirishni yoqing. Keyin Google Search Console va Yandex Webmaster'ga `https://agroxizmat.uz/sitemap.xml` ni qo'shing. Eski manzillar o'zi yo'naltiriladi.

## 4. Yangilash

```bash
PHP=/opt/plesk/php/8.4/bin/php ./deploy.sh
```

Skript baza nusxasini oladi, saytni qisqa muddat to'xtatadi, yangilaydi va qayta yoqadi. Dizayn o'zgargan bo'lsa, avval yangi `public/build` ni yuklang.

## 5. Zaxira nusxa

| Nima | Qachon |
|---|---|
| Baza | dushanba–shanba 02:00 |
| Baza, yuklangan fayllar, `.env` | yakshanba 02:00 |
| Eskilarini o'chirish | har kuni 01:30 (7 kun hammasi, keyin siyraklashadi, jami 5 GB gacha) |
| Nusxa bor-yo'qligini tekshirish | har kuni 08:00, muammo bo'lsa xat keladi |

Nusxalar `BACKUP_PATH` papkasida turadi. **Server ishdan chiqsa, ular ham yo'qoladi**: haftada bir marta boshqa joyga ko'chiring (Plesk'ning masofaviy nusxasi yoki `rsync`). Arxiv parolini serverdan tashqarida saqlang.

### Tiklash

```bash
7z x ARXIV.zip -oTIKLASH            # parol: BACKUP_ARCHIVE_PASSWORD
php artisan down
mysql -u FOYDALANUVCHI -p BAZA < TIKLASH/db-dumps/mysql-*.sql
rsync -a TIKLASH/storage/app/public/ storage/app/public/
rsync -a TIKLASH/storage/app/private/ storage/app/private/
php artisan migrate --force && php artisan optimize && php artisan up
```

Haftalik arxivdagi `.env` ni ham tiklang, aks holda `APP_KEY` mos kelmaydi.

## 6. Muammo bo'lsa

- Xatolar: `storage/logs/laravel-SANA.log`
- Yuborilmagan xatlar: `php artisan queue:failed`, qayta yuborish: `php artisan queue:retry all`
- Dasturda zaiflik bor-yo'qligi (oyiga bir marta, kompyuterda): `composer audit` va `npm audit`
