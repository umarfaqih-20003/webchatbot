# Gunakan image resmi PHP 8.4 dengan Alpine Linux agar ukurannya ringan
FROM php:8.4-fpm-alpine

# Install library pendukung sistem dan ekstensi PHP yang dibutuhkan Laravel
RUN apk add --no-cache \
    nginx \
    supervisor \
    curl \
    libpng-dev \
    libxml2-dev \
    zip \
    unzip

RUN docker-php-ext-install pdo pdo_mysql bcmath

# Copy file konfigurasi Nginx yang kita buat nanti ke dalam server
COPY nginx.conf /etc/nginx/nginx.conf

# Set folder kerja di dalam server
WORKDIR /var/www/html

# Salin seluruh isi proyek Laravel kita ke dalam server
COPY . .

# Install Composer dan dependensi Laravel (tanpa phpunit/dev-tools agar cepat)
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
RUN composer install --no-dev --optimize-autoloader

# Atur izin folder agar Laravel bisa menulis log dan cache
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Buka port 80 untuk akses web
EXPOSE 80

# Jalankan PHP-FPM dan Nginx secara bersamaan saat server menyala
CMD ["sh", "-c", "php-fpm -D && nginx -g 'daemon off;'"]