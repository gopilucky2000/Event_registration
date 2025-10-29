# Use an official PHP image with the Apache web server
FROM php:8.2-apache

# Install the necessary PHP extension for MySQL (mysqli)
RUN docker-php-ext-install mysqli 

# Enable Apache's mod_rewrite module (useful for clean URLs/routing)
RUN a2enmod rewrite

# Set the working directory inside the container
WORKDIR /var/www/html