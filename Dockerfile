# Stage 1: Build frontend assets
FROM node:20-alpine AS frontend-builder
WORKDIR /app
COPY package*.json ./
RUN npm ci
COPY . .
RUN npm run build

# Stage 2: Run the Laravel application
FROM serversideup/php:8.3-fpm-nginx

# Switch to root to install required extensions and permissions
USER root

# Install required PHP extensions for Laravel, Filament & PostgreSQL
RUN install-php-extensions intl zip bcmath pdo_pgsql

# Copy application files
COPY --chown=www-data:www-data . /var/www/html

# Copy compiled frontend assets from Stage 1
COPY --from=frontend-builder --chown=www-data:www-data /app/public/build /var/www/html/public/build

# Set correct permissions
RUN chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Switch back to www-data for composer and runtime
USER www-data

# Install PHP dependencies
WORKDIR /var/www/html
RUN composer install --no-interaction --no-dev --optimize-autoloader --no-scripts --ignore-platform-reqs

# Expose port 8080 (serversideup/php default for Nginx)
EXPOSE 8080
