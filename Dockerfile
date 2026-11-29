FROM php:8.4-apache

# 1. Install paket sistem & ekstensi PHP yang dibutuhkan Laravel & MySQL/TiDB
RUN apt-get update && apt-get install -y \
    libzip-dev zip unzip git curl libpng-dev libonig-dev libxml2-dev libsqlite3-dev pkg-config ca-certificates \
    && docker-php-ext-install pdo_mysql pdo_sqlite mbstring exif pcntl bcmath gd zip \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# 2. Aktifkan mod_rewrite Apache & arahkan DocumentRoot ke /var/www/html/public
RUN a2enmod rewrite
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf /etc/apache2/conf-available/*.conf

# 3. Install Composer versi terbaru
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 4. Atur direktori kerja & salin seluruh file proyek
WORKDIR /var/www/html
COPY . .

# 5. Install paket Laravel tanpa dev-dependencies & buat storage link
RUN composer install --no-dev --optimize-autoloader --no-interaction
RUN php artisan storage:link || true

# 6. Atur hak akses folder storage & bootstrap/cache
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# 7. Atur Apache hanya pada Listen & VirtualHost port 8000
EXPOSE 8000
RUN sed -ri -e 's/Listen 80/Listen 8000/g' /etc/apache2/ports.conf \
    && sed -ri -e 's/<VirtualHost \*:80>/<VirtualHost *:8000>/g' /etc/apache2/sites-available/000-default.conf

# 8. Jalankan migrasi & seeder (tidak menghentikan Apache jika seeder sudah pernah dijalankan)
CMD ["sh", "-c", "php artisan migrate --force && (php artisan db:seed --force || true) && apache2-foreground"]