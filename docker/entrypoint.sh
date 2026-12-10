#!/bin/sh
# Uruchamiane przy każdym starcie kontenera, przed serwerem Apache.
set -e

mkdir -p /data storage/logs storage/framework/cache/data storage/framework/sessions storage/framework/views

# Klucz aplikacji (APP_KEY): generowany przy pierwszym starcie i trzymany w wolumenie /data,
# dzięki czemu nie ma go ani w repozytorium, ani w obrazie.
if [ -z "$APP_KEY" ]; then
    [ -f /data/app_key ] || php artisan key:generate --show > /data/app_key
    APP_KEY="$(cat /data/app_key)"
    export APP_KEY
fi

# Baza SQLite w wolumenie – dane przetrwają restart i przebudowę kontenera
touch /data/database.sqlite
php artisan migrate --force

# Przykładowe oferty tylko przy pierwszym uruchomieniu
if [ ! -f /data/.seeded ]; then
    php artisan db:seed --force
    touch /data/.seeded
fi

# Cache konfiguracji, tras i widoków – szybsze działanie w produkcji
php artisan optimize

# Apache działa jako www-data – musi móc zapisywać bazę i pliki tymczasowe
chown -R www-data:www-data /data storage bootstrap/cache

exec apache2-foreground
