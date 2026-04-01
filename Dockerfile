# Stage 1: Base PHP image with extensions
FROM php:8.2-fpm as base

# Set working directory
WORKDIR /var/www/html

# Install system dependencies and required PHP extensions
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    netcat-openbsd \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Install PHP extensions required by Laravel
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Stage 2: Composer dependencies build
FROM base as builder

# Install composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copy only composer files to cache the dependencies layer
COPY composer.json composer.lock ./

# Install dependencies before full copy for caching
RUN composer install --no-dev --optimize-autoloader --no-scripts --no-interaction

# Stage 3: Final Production Image
FROM base as production

# Create a non-root user (optional but a good practice if possible, though Laravel requires some www-data alignment)
# Setting up standard www-data permissions

# Copy installed composer vendors from the builder stage
COPY --from=builder /var/www/html/vendor /var/www/html/vendor

# Copy the rest of the application
COPY . /var/www/html

# Copy the custom entrypoint script
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

# Run composer auto scripts safely now that the code exists
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
RUN composer dump-autoload --optimize

# Generate application key and cache configs during build (requires build args or a .env for dummy build step)
# Since production keys shouldn't be baked in, we will handle cache/key setup either via entrypoint or CI. 
# We'll use the entrypoint.

EXPOSE 9000

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
