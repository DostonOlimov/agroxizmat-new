#!/usr/bin/env bash
# Serverda yangi versiyani o'rnatadi. Loyiha papkasida: PHP=/opt/plesk/php/8.4/bin/php ./deploy.sh
set -euo pipefail
case "$0" in */*) cd "${0%/*}" ;; esac

PHP="${PHP:-php}"
COMPOSER="${COMPOSER:-$(command -v composer || true)}"

[ -f .env ] || { echo ".env topilmadi (.env.production.example'dan nusxa oling)"; exit 1; }
[ -f public/build/manifest.json ] || { echo "public/build yo'q: 'npm run build' natijasini yuklang"; exit 1; }
[ ! -e public/hot ] || { echo "public/hot qolib ketgan: uni o'chiring, aks holda dizayn yuklanmaydi"; exit 1; }

if [ -d .git ]; then git pull --ff-only; fi

# Plesk'da composer PHP fayl emas, shell skript: PHP orqali ochilsa, hech narsa o'rnatmaydi.
[ -f "$COMPOSER" ] || { echo "composer topilmadi: COMPOSER=/yo'l/composer.phar bilan ishga tushiring"; exit 1; }
IFS= read -r COMPOSER_HEAD < "$COMPOSER" || true
case "$COMPOSER_HEAD" in
    '#!'*sh*) COMPOSER_CMD=("$COMPOSER") ;;
    *) COMPOSER_CMD=("$PHP" "$COMPOSER") ;;
esac
"${COMPOSER_CMD[@]}" install --no-dev --optimize-autoloader --no-interaction

"$PHP" artisan down --retry=30
trap '"$PHP" artisan up' EXIT

"$PHP" artisan migrate --force
[ -e public/storage ] || "$PHP" artisan storage:link
"$PHP" artisan optimize:clear
# Keshga loyihaning to'liq yo'li yoziladi. Cheklangan (chroot) terminalda bu yo'l saytnikidan farq qiladi va sayt 500 beradi.
if [[ "$(pwd -P)" == /var/www/vhosts/* ]] && command -v dirname >/dev/null; then
    "$PHP" artisan optimize
    "$PHP" artisan filament:optimize
else
    echo "Diqqat: terminal cheklangan (chroot), kesh yaratilmadi. Sayt keshsiz ishlaydi."
fi
# "$PHP" artisan queue:restart

echo "Tayyor."
