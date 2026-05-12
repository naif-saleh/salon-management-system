# Stage 1: Backend Builder
FROM php:8.3-alpine AS backend-builder

WORKDIR /app

# Install system dependencies
RUN apk add --no-cache \
    curl \
    libpng-dev \
    libxml2-dev \
    zip \
    unzip

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copy only composer files first for caching
COPY composer.json composer.lock ./

# Install dependencies
RUN composer install \
    --no-interaction \
    --no-plugins \
    --no-scripts \
    --no-dev \
    --prefer-dist

# Stage 2: Frontend Builder
FROM node:20-alpine AS frontend-builder

WORKDIR /app

# Copy package files
COPY package.json package-lock.json ./

# Install dependencies
RUN npm ci

# Copy application code
COPY . .

# Copy vendor from backend-builder (needed for Flux CSS)
COPY --from=backend-builder /app/vendor ./vendor

# Build assets
RUN npm run build

# Stage 3: App (PHP-FPM)
FROM php:8.3-fpm-alpine AS app

# Set working directory
WORKDIR /var/www

# Install system dependencies and PHP extensions
RUN apk add --no-cache \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    libzip-dev \
    oniguruma-dev \
    libxml2-dev \
    icu-dev \
    linux-headers \
    $PHPIZE_DEPS

RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        gd \
        pdo_mysql \
        bcmath \
        zip \
        intl \
        opcache \
        mbstring

# Install Redis extension
RUN pecl install redis \
    && docker-php-ext-enable redis

# Clean up
RUN apk del $PHPIZE_DEPS

# Copy application code
COPY . .

# Copy vendor from backend-builder
COPY --from=backend-builder /app/vendor ./vendor

# Copy built assets from frontend-builder
COPY --from=frontend-builder /app/public/build ./public/build

# Copy entrypoint script
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

# Set permissions
RUN chown -R www-data:www-data /var/www

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["php-fpm"]

# Stage 4: Web (Nginx)
FROM nginx:alpine AS web

# Copy Nginx config
COPY docker/nginx.conf /etc/nginx/nginx.conf

# Copy public assets from frontend-builder
COPY --from=frontend-builder /app/public /var/www/public

# Set working directory
WORKDIR /var/www
