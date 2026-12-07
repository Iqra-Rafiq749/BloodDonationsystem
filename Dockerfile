FROM php:8.2-apache

# Install MySQL PHP extensions and enable Apache modules
RUN docker-php-ext-install mysqli pdo_mysql \
    && a2enmod rewrite headers

# Pass Authorization header to PHP for Bearer token authentication
COPY docker/apache-auth.conf /etc/apache2/conf-available/apache-auth.conf
RUN a2enconf apache-auth

WORKDIR /var/www/html

# Copy backend source files
COPY . /var/www/html/

# Set permissions for Apache user
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80

HEALTHCHECK --interval=30s --timeout=5s --start-period=10s --retries=3 \
  CMD php -r "exit(@file_get_contents('http://localhost/api/index.php') === false ? 1 : 0);"
