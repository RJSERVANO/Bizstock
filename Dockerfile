FROM php:8.5-apache-bookworm
RUN apt-get update && apt-get install -y --no-install-recommends libpq-dev libonig-dev libpng-dev libjpeg62-turbo-dev libwebp-dev unzip ca-certificates \
    && docker-php-ext-configure gd --with-jpeg --with-webp \
    && docker-php-ext-install -j2 pdo_mysql pdo_pgsql mbstring gd \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2.9 /usr/bin/composer /usr/local/bin/composer
WORKDIR /var/www/bizstock
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --no-scripts --no-autoloader
COPY . .
RUN composer dump-autoload --no-dev --optimize \
    && composer validate --strict \
    && composer check-platform-reqs --no-dev \
    && find src config public templates bin database -type f -name '*.php' -print0 | xargs -0 -n 1 php -l \
    && php -v \
    && php bin/assets.php && php bin/check-runtime.php \
    && chmod +x bin/start-vercel.sh
COPY config/vercel/apache.conf /etc/apache2/sites-available/000-default.conf
COPY config/vercel/php.ini /usr/local/etc/php/conf.d/bizstock.ini
ENV APP_ENV=production APP_BASE_PATH="" SESSION_DRIVER=database IMAGE_DRIVER=database APP_LOG_PATH=php://stderr APP_PROXY_MODE=vercel APP_STREAM_RESPONSES=1
EXPOSE 80
CMD ["sh", "bin/start-vercel.sh"]
