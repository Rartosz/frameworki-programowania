# Obraz produkcyjny LabratsJobs.pl: PHP 8.4 + Apache, baza SQLite w wolumenie.
# Budowanie w 3 etapach – do końcowego obrazu trafiają tylko gotowe pliki.

# --- Etap 1: zależności PHP (bez pakietów deweloperskich) ---
FROM composer:2 AS vendor
WORKDIR /app
COPY . .
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-progress

# --- Etap 2: front-end (Bulma/SCSS + Alpine.js) -> public/build ---
FROM node:24-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json .npmrc ./
RUN npm ci
COPY vite.config.js ./
COPY resources ./resources
RUN npm run build

# --- Etap 3: obraz końcowy ---
FROM php:8.4-apache

# Produkcyjne ustawienia PHP (brak wyświetlania błędów użytkownikowi)
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

# Apache serwuje katalog public/, a każde nieznane żądanie przekazuje do index.php (routing Laravela)
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
RUN echo "ServerName localhost" > /etc/apache2/conf-enabled/servername.conf

WORKDIR /var/www/html
COPY --from=vendor /app ./
COPY --from=assets /app/public/build ./public/build
COPY docker/entrypoint.sh /usr/local/bin/entrypoint
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint && chmod +x /usr/local/bin/entrypoint

EXPOSE 80
ENTRYPOINT ["entrypoint"]
