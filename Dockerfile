# ---- Tahap 1: install dependensi PHP dengan Composer ----
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json ./
RUN composer install --no-dev --no-interaction --no-scripts --prefer-dist --ignore-platform-reqs --optimize-autoloader

# ---- Tahap 2: Apache + PHP 8.3 ----
FROM php:8.3-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends libicu-dev libpng-dev libfreetype6-dev libjpeg62-turbo-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install intl mysqli gd \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

# Document root diarahkan ke folder public CodeIgniter
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri 's!AllowOverride None!AllowOverride All!g' /etc/apache2/apache2.conf

# Railway meneruskan request HTTPS ke container lewat HTTP. Header X-Forwarded-Proto
# dipakai untuk menandai request sebagai HTTPS supaya cookie secure bisa dikirim.
RUN echo 'SetEnvIf X-Forwarded-Proto "^https$" HTTPS=on' > /etc/apache2/conf-available/proxy-https.conf \
    && a2enconf proxy-https

WORKDIR /var/www/html
COPY . .
COPY --from=vendor /app/vendor ./vendor
RUN rm -f .env && chown -R www-data:www-data writable

ENV CI_ENVIRONMENT=production
COPY docker/start.sh /usr/local/bin/start.sh
RUN chmod +x /usr/local/bin/start.sh
CMD ["start.sh"]
