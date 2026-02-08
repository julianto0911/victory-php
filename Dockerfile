# Base image
FROM php:8.2-apache

# ===============================
# System packages & PHP extensions
# ===============================
RUN apt-get update && apt-get install -y \
        git \
        libzip-dev \
        libpq-dev \
        curl \
        zip \
        unzip \
        imagemagick \
        libmagickwand-dev \
        libpng-dev \
        libjpeg-dev \
        libfreetype6-dev \
        libonig-dev \
        libicu-dev \
        ghostscript \
    && docker-php-ext-configure zip \
    && docker-php-ext-install zip \
    && pecl install imagick \
    && docker-php-ext-enable imagick \
    && docker-php-ext-install mysqli pdo pdo_mysql \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# ===============================
# Apache configuration
# ===============================
RUN a2enmod rewrite 
RUN echo "ServerName localhost" >> /etc/apache2/apache2.conf

# Redirect Apache logs to Docker stdout/stderr
RUN ln -sf /proc/self/fd/1 /var/log/apache2/access.log \
 && ln -sf /proc/self/fd/2 /var/log/apache2/error.log \
 && ln -sf /proc/self/fd/1 /var/log/apache2/other_vhosts_access.log

# Set timezone system 
RUN ln -snf /usr/share/zoneinfo/Asia/Jakarta /etc/localtime \
 && echo "Asia/Jakarta" > /etc/timezone

# ===============================
# PHP logging (Docker-native)
# ===============================
RUN echo "log_errors = On" > /usr/local/etc/php/conf.d/app-logging.ini \
 && echo "error_log = /proc/self/fd/2" >> /usr/local/etc/php/conf.d/app-logging.ini \
 && echo "display_errors = Off" >> /usr/local/etc/php/conf.d/app-logging.ini \
 && echo "error_reporting = E_ALL" >> /usr/local/etc/php/conf.d/app-logging.ini \
 && echo "log_errors_max_len = 10240" >> /usr/local/etc/php/conf.d/app-logging.ini \
 && echo "date.timezone = Asia/Jakarta" >> /usr/local/etc/php/conf.d/app-logging.ini

# ===============================
# Composer
# ===============================
RUN curl -sS https://getcomposer.org/installer | php \
    -- --install-dir=/usr/local/bin --filename=composer

# ===============================
# Application setup
# ===============================
WORKDIR /var/www/html

COPY . /var/www/html/

RUN composer install --ignore-platform-reqs --prefer-dist

# Permissions
RUN chown -R www-data:www-data /var/www/html \
 && chmod -R 755 /var/www/html

# Allow .htaccess overrides
RUN sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

# Expose port
EXPOSE 80

# Start Apache
CMD ["apache2-foreground"]
