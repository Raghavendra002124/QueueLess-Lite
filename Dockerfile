
FROM php:8.2-apache

# Install PHP MySQL extension
RUN docker-php-ext-install pdo_mysql

# Copy project files
WORKDIR /var/www/html
COPY . /var/www/html/

# Copy TiDB SSL certificate
COPY certs/isrgrootx1.pem /etc/ssl/certs/isrgrootx1.pem

# Set permissions
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80
