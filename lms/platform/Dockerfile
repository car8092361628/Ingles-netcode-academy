# PHP 8.2 + Apache + PostgreSQL PDO extension
FROM php:8.2-apache

# Install PDO PostgreSQL extension
RUN apt-get update -qq && apt-get install -y --no-install-recommends \
      libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Apache config: allow .htaccess + point DocumentRoot to /var/www/html
RUN echo '<Directory /var/www/html>\n\
    Options Indexes FollowSymLinks\n\
    AllowOverride All\n\
    Require all granted\n\
</Directory>' > /etc/apache2/conf-available/netcode.conf \
    && a2enconf netcode

# Custom Virtual Host: serves public/ as root, but api/ and config/ are accessible
# from PHP includes (they live at /var/www/api and /var/www/config)
COPY apache.conf /etc/apache2/sites-available/000-default.conf

# PHP settings
RUN echo "display_errors = Off\n\
error_reporting = E_ALL\n\
log_errors = On\n\
upload_max_filesize = 20M\n\
post_max_size = 20M\n\
session.gc_maxlifetime = 86400" >> /usr/local/etc/php/conf.d/netcode.ini

EXPOSE 80
