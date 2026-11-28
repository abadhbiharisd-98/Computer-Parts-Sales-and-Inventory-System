FROM php:8.2-apache

# Install required system packages, MariaDB server & client for standalone/fallback database support
RUN apt-get update && apt-get install -y \
    mariadb-server \
    mariadb-client \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libzip-dev \
    zip \
    unzip \
    && rm -rf /var/lib/apt/lists/*

# Configure and install PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) mysqli pdo_mysql gd zip

# Enable Apache modules
RUN a2enmod rewrite headers

# Copy application files into Apache web root
COPY . /var/www/html/

# Set working directory
WORKDIR /var/www/html

# Configure file permissions and executable flags
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html \
    && chmod +x /var/www/html/start.sh

# Render dynamically binds port (defaults to 10000)
EXPOSE 10000

# Run Apache & database initialization script
CMD ["/var/www/html/start.sh"]
