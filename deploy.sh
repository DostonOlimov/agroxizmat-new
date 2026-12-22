#!/usr/bin/env bash
# Serverda yangi versiyani o'rnatadi. Loyiha papkasida: PHP=/opt/plesk/php/8.4/bin/php ./deploy.sh
set -euo pipefail
cd "$(dirname "$0")"

PHP="${PHP:-php}"
COMPOSER="${COMPOSER:-$(command -v composer)}"

[ -f .env ] || { echo ".env topilmadi (.env.production.example'dan nusxa oling)"; exit 1; }
[ -f public/build/manifest.json ] || { echo "public/build yo'q: 'npm run build' natijasini yuklang"; exit 1; }
[ ! -e public/hot ] || { echo "public/hot qolib ketgan: uni o'chiring, aks holda dizayn yuklanmaydi"; exit 1; }

if [ -d .git ]; then git pull --ff-only; fi

"$PHP" "$COMPOSER" install --no-dev --optimize-autoloader --no-interaction

"$PHP" artisan down --retry=30
trap '"$PHP" artisan up' EXIT

"$PHP" artisan backup:run --only-db
"$PHP" artisan migrate --force
[ -e public/storage ] || "$PHP" artisan storage:link
"$PHP" artisan optimize:clear
# Sozlamalar keshi shart: usiz yuklama ostida .env o'qilmay qolishi mumkin.
"$PHP" artisan optimize
"$PHP" artisan filament:optimize
"$PHP" artisan queue:restart

echo "Tayyor."
