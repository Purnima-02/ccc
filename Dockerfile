# Stage 1: Build the supervisor installation
FROM python:3.11-slim AS python_stage

# Install supervisor using pip in the python-based image
RUN pip install supervisor

# Stage 2: PHP Image for the actual application
FROM php:8.2-fpm

# Install required dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libzip-dev \
    unzip \
    libonig-dev \
    nginx \
    cron \
    python3 \
    python3-pip \
    python3-dev \
    supervisor \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Set working directory
WORKDIR /var/www/html

# Copy application files
COPY . /var/www/html

# Ensure required directories exist and set permissions
RUN mkdir -p /var/www/html/storage /var/www/html/bootstrap/cache \
    && chown -R www-data:www-data /var/www/html \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Install PHP extensions and Composer
RUN docker-php-ext-configure gd --with-freetype --with-jpeg && \
    docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip && \
    curl -sS https://getcomposer.org/installer | php && mv composer.phar /usr/local/bin/composer

# Install project dependencies
RUN composer install --no-dev --optimize-autoloader

# Ensure permissions are correct after dependencies are installed
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Update PHP settings
RUN echo "upload_max_filesize = 100M" > /usr/local/etc/php/conf.d/uploads.ini && \
    echo "post_max_size = 100M" >> /usr/local/etc/php/conf.d/uploads.ini && \
    echo "max_execution_time = 300" >> /usr/local/etc/php/conf.d/uploads.ini && \
    echo "memory_limit = 512M" >> /usr/local/etc/php/conf.d/uploads.ini

# Remove default Nginx configuration
RUN rm -f /etc/nginx/sites-enabled/default /etc/nginx/sites-available/default

# Copy custom Nginx configuration
COPY ./nginx/dreamcareerindia.conf /etc/nginx/conf.d/dreamcareerindia.conf

# Copy custom Nginx configuration
COPY ./nginx/dreamcareerindia.conf /etc/nginx/sites-available/dreamcareerindia.conf

# Enable the configuration
RUN ln -s /etc/nginx/sites-available/dreamcareerindia.conf /etc/nginx/sites-enabled/

# Copy Cron job file and configure
COPY ./docker/dreamcareer-crontab /etc/cron.d/dreamcareer-crontab
RUN chmod 0644 /etc/cron.d/dreamcareer-crontab \
    && crontab /etc/cron.d/dreamcareer-crontab \
    && touch /var/log/cron.log

# Copy supervisord configuration
COPY ./docker/supervisord.conf /etc/supervisor/supervisord.conf

# Add WebSocket Supervisor configuration
COPY ./docker/websocket-supervisor.conf /etc/supervisor/conf.d/websocket-supervisor.conf

# Set ownership for all copied files
RUN chown -R www-data:www-data /var/www/html

# Ensure permissions are correctly applied
RUN chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Expose ports for PHP-FPM and Nginx
EXPOSE 9000 80 8080 6001

# Start supervisord to manage all services
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/supervisord.conf"]

