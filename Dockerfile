FROM php:8.4-apache

# 1. Install paket sistem & ekstensi PHP yang dibutuhkan Laravel 13 dan MySQL/TiDB
RUN apt-get update && apt-get install -y \
    libzip-dev zip unzip git curl libpng-dev libonig-dev libxml2-dev libsqlite3-dev pkg-config ca-certificates \
    && docker-php-ext-install pdo_mysql pdo_sqlite mbstring exif pcntl bcmath gd zip \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# 2. Aktifkan mod_rewrite Apache & arahkan DocumentRoot ke folder /public
RUN a2enmod rewrite
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# 3. Install Composer versi terbaru
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 4. Atur direktori kerja & salin seluruh file proyek
WORKDIR /var/www/html
COPY . .

# 5. Install paket Laravel tanpa dev-dependencies & buat storage link
RUN composer install --no-dev --optimize-autoloader --no-interaction
RUN php artisan storage:link || true

# 6. Atur hak akses folder storage & bootstrap/cache agar tidak permission denied
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# 7. Atur Apache agar berjalan di port 8000 (standar Railway)
EXPOSE 8000
RUN sed -i 's/80/8000/g' /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf

# 8. Jalankan migrasi & seeder database otomatis lalu nyalakan server Apache
CMD ["sh", "-c", "php artisan migrate --force && php artisan db:seed --force && apache2-foreground"]