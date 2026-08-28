FROM php:8.3-apache

WORKDIR /var/www/html

# Install SQLite development libraries and PHP extensions
RUN apt-get update \
    && apt-get install -y --no-install-recommends libsqlite3-dev \
    && docker-php-ext-install pdo pdo_sqlite \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Copy complete project
COPY . /var/www/html/

# Apache should serve the public directory
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

# Configure Apache DocumentRoot
RUN sed -ri -e 's!/var/www/html!/var/www/html/public!g' \
    /etc/apache2/sites-available/*.conf \
    /etc/apache2/apache2.conf \
    /etc/apache2/conf-available/*.conf

RUN a2enmod rewrite

EXPOSE 80