FROM php:8.4-fpm

WORKDIR /var/www

# ---------------------------
# System Dependencies
# ---------------------------
RUN apt-get update && apt-get install -y --no-install-recommends \
    supervisor \
    curl \
    gnupg \
    git \
    unzip \
    libonig-dev \
    libzip-dev \
    libicu-dev \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libssl-dev \
    && rm -rf /var/lib/apt/lists/*

# ---------------------------
# Install Node.js 20
# ---------------------------
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs

# ---------------------------
# PHP Extensions
# ---------------------------
RUN docker-php-ext-configure gd --with-freetype --with-jpeg

RUN docker-php-ext-install \
    pdo_mysql \
    mbstring \
    bcmath \
    pcntl \
    intl \
    zip \
    gd \
    opcache

# ---------------------------
# Redis + Swoole
# ---------------------------
RUN pecl install redis swoole \
    && docker-php-ext-enable redis swoole

# ---------------------------
# Composer
# ---------------------------
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# ---------------------------
# Config Files
# ---------------------------
COPY docker/web/laravel.ini /usr/local/etc/php/conf.d/
COPY docker/web/supervisor.conf /etc/supervisor/conf.d/
COPY docker/web/entrypoint.sh /usr/local/bin/

RUN chmod +x /usr/local/bin/entrypoint.sh

# ---------------------------
# Copy Source
# ---------------------------
COPY backend ./backend
COPY frontend ./frontend

RUN chown -R www-data:www-data /var/www

EXPOSE 8000 5173

ENTRYPOINT ["entrypoint.sh"]
