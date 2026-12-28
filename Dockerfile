FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-scripts

FROM php:8.4-apache
RUN docker-php-ext-install mysqli curl \
    && a2enmod rewrite deflate expires headers \
    && sed -ri 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf \
    && mkdir -p /var/lib/php/sessions \
    && chown www-data:www-data /var/lib/php/sessions
COPY --from=vendor /app/vendor /var/www/html/vendor
COPY . /var/www/html
RUN apt-get update \
    && apt-get install -y --no-install-recommends curl ca-certificates \
    && curl -fsSL https://codeload.github.com/kokelazagna/computing-veterans/tar.gz/refs/heads/main -o /tmp/repo.tar.gz \
    && mkdir -p /tmp/repo \
    && tar -xzf /tmp/repo.tar.gz -C /tmp/repo --strip-components=1 \
    && cp -r /tmp/repo/assets/public/images/. /var/www/html/assets/public/images/ \
    && rm -rf /tmp/repo /tmp/repo.tar.gz /var/lib/apt/lists/*
RUN chown -R www-data:www-data /var/www/html/assets/public/images
COPY docker-start.sh /usr/local/bin/docker-start.sh
RUN chmod +x /usr/local/bin/docker-start.sh
EXPOSE 8080
CMD ["docker-start.sh"]
